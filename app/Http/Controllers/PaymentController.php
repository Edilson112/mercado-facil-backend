<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;
use App\Models\Transaction;
use App\Models\Vendor;
use App\Models\Account;
use Illuminate\Support\Facades\Log;

class PaymentController extends Controller
{
    public function store(Request $request)
    {
        // 1. Validação dos dados
        $validated = $request->validate([
            'nui' => 'required|exists:vendors,nui',
            'amount' => 'required|numeric|min:1',
            'origin_channel_id' => 'required|exists:origin_channels,id',
        ]);

        // 2. Procurar o Vendedor pelo NUI
        $vendor = Vendor::where('nui', $request->nui)->first();

        try {
            // 3. Criar a Transação (Relacionamento 1 para Muitos)
            $transaction = Transaction::create([
                'vendor_id' => $vendor->id,
                'origin_channel_id' => $request->origin_channel_id,
                'amount' => $request->amount,
                'status' => 'pending',
                'observacao' => $this->getObservacaoByChannel($request->origin_channel_id),
            ]);

            return response()->json([
                'message' => 'Pagamento iniciado com sucesso!',
                'transaction_id' => $transaction->id
            ], 201);

        } catch (\Exception $e) {
            Log::error("Falha no pagamento NUI {$request->nui}: " . $e->getMessage());
            return response()->json(['error' => 'Erro ao processar pagamento'], 500);
        }
    }

    public function reconcile(Request $request)
    {
        $request->validate([
            'mpesa_reference' => 'required|string|exists:transactions,mpesa_reference',
        ]);

        return DB::transaction(function () use ($request) {
            $transaction = Transaction::where('mpesa_reference', $request->mpesa_reference)
                ->where('status', 'pending')
                ->firstOrFail();

            // Verificar se ainda tem saldo a pagar
            $account = $transaction->account;
            if ($account->balance <= 0) {
                return response()->json([
                    'error' => 'Não é possível pagar. O vendedor já está quite (saldo = 0)'
                ], 422);
            }

            // Calcular valor a debitar (não pode ultrapassar o saldo devido)
            $amountToDebit = min($transaction->amount, $account->balance);
            
            if ($amountToDebit < $transaction->amount) {
                // Atualiza o valor da transação para o valor realmente pago
                $transaction->update([
                    'amount' => $amountToDebit,
                    'status' => 'completed'
                ]);
                
                $message = "Pagamento parcial! Valor devido: {$account->balance} MT. Pago: {$amountToDebit} MT.";
            } else {
                $transaction->update(['status' => 'completed']);
                $message = "Pagamento confirmado!";
            }

            // Debitar o valor
            $account->decrement('balance', $amountToDebit);

            // Log de Auditoria
            \App\Models\Log::create([
                'tenant_id' => $transaction->tenant_id,
                'message'   => "Pagamento confirmado: Ref {$transaction->mpesa_reference} para Vendedor {$transaction->vendor_id}"
            ]);

            return response()->json([
                'message' => $message,
                'remaining_balance' => $account->balance
            ]);
        });
    }

    public function cashPayment(Request $request)
    {
        // Validação
        $validated = $request->validate([
            'nui' => 'required|exists:vendors,nui',
            'amount' => 'required|numeric|min:1',
            'origin_channel_id' => 'required|exists:origin_channels,id',
            'observacao' => 'nullable|string'
        ]);

        $vendor = Vendor::where('nui', $request->nui)->first();
        
        // Buscar a conta
        $account = Account::where('vendor_id', $vendor->id)->first();
        
        // VERIFICAR SE JÁ ESTÁ PAGO (SALDO = 0)
        if (!$account || $account->balance <= 0) {
            return response()->json([
                'error' => 'Não é possível pagar. O vendedor já está quite (nada a pagar)!'
            ], 422);
        }
        
        // VERIFICAR SE O VALOR É MAIOR QUE O SALDO DEVIDO
        if ($request->amount > $account->balance) {
            return response()->json([
                'error' => "O valor ({$request->amount} MT) é maior que o valor devido (" . number_format($account->balance, 2) . " MT).",
                'remaining_balance' => $account->balance
            ], 422);
        }

        try {
            $observacao = $request->observacao ?? $this->getObservacaoByChannel($request->origin_channel_id);
            
            // Criar transação com status completed
            $transaction = Transaction::create([
                'vendor_id' => $vendor->id,
                'origin_channel_id' => $request->origin_channel_id,
                'amount' => $request->amount,
                'status' => 'completed',
                'mpesa_reference' => 'CASH_' . uniqid(),
                'observacao' => $observacao,
                'payment_date' => now()
            ]);

            // Debitar o valor (diminuir a multa/taxa a pagar)
            $account->decrement('balance', $request->amount);
            
            $remaining = $account->balance;
            
            // Verificar se após o pagamento ficou quite
            if ($remaining <= 0) {
                $message = 'Pagamento realizado com sucesso! O vendedor está QUITE (nada a pagar).';
            } else {
                $message = 'Pagamento realizado com sucesso! Saldo restante a pagar: ' . number_format($remaining, 2) . ' MT';
            }

            return response()->json([
                'message' => $message,
                'transaction_id' => $transaction->id,
                'remaining_balance' => $remaining
            ], 201);

        } catch (\Exception $e) {
            Log::error("Falha no pagamento NUI {$request->nui}: " . $e->getMessage());
            return response()->json(['error' => 'Erro ao processar pagamento'], 500);
        }
    }

    /**
     * Retorna a observação baseada no canal de pagamento
     */
    private function getObservacaoByChannel($channelId)
    {
        $channels = [
            1 => 'Pagamento via Dinheiro',
            2 => 'Pagamento via SMS',
            3 => 'Pagamento via USSD',
            4 => 'Pagamento via Transferência',
        ];
        
        return $channels[$channelId] ?? 'Pagamento registado';
    }
}