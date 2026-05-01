<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;
use App\Models\Transaction;
use App\Models\Vendor;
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
                'status' => 'pending', // Fica pendente até à RN02 (M-Pesa)
            ]);

            return response()->json([
                'message' => 'Pagamento iniciado com sucesso!',
                'transaction_id' => $transaction->id
            ], 201);

        } catch (\Exception $e) {
            // 4. Registo de Falha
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

        // Atualiza a transação
        $transaction->update(['status' => 'completed']);

        // Move o dinheiro para o saldo real do vendedor
        $transaction->account->increment('balance', $transaction->amount);

        // Log de Auditoria (RN04)
        \App\Models\Log::create([
            'tenant_id' => $transaction->tenant_id,
            'message'   => "Pagamento confirmado: Ref {$transaction->mpesa_reference} para Vendedor {$transaction->vendor_id}"
        ]);

        return response()->json(['message' => 'Saldo atualizado com sucesso!']);
    });
}


}