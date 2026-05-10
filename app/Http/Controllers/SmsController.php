<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Vendor;
use App\Models\Transaction;
use App\Models\Account;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class SmsController extends Controller
{
    public function callback(Request $request)
    {
        // Log para debug
        Log::info('SMS Request:', $request->all());
        
        // Dados recebidos da Africa's Talking
        $from = $request->input('from');
        $text = $request->input('text');
        
        // Limpar e formatar o texto
        $text = trim($text);
        $parts = explode(' ', $text);
        $command = strtolower($parts[0] ?? '');
        
        // Limpar número de telefone
        $cleanPhone = preg_replace('/[^0-9]/', '', $from);
        
        // Buscar vendedor pelo telefone
        $vendor = Vendor::where('phone_number', $cleanPhone)->first();
        
        if (!$vendor) {
            $vendor = Vendor::where('phone_number', $from)->first();
        }
        
        // Processar comandos
        switch ($command) {
            case 'saldo':
            case 's':
                return $this->checkBalance($vendor, $from);
                
            case 'pagar':
            case 'pg':
            case 'p':
                if (isset($parts[1])) {
                    $amount = $parts[1];
                    return $this->makePayment($vendor, $from, $amount);
                }
                return $this->sendSms($from, "Formato inválido! Use: PAGAR 500");
                
            case 'extrato':
            case 'e':
                return $this->getStatement($vendor, $from);
                
            case 'ajuda':
            case 'a':
            case 'help':
                return $this->sendHelp($from);
                
            default:
                return $this->sendHelp($from);
        }
    }
    
    private function checkBalance($vendor, $from)
    {
        if (!$vendor) {
            return $this->sendSms($from, "❌ Vendedor nao encontrado! Cadastre-se primeiro.");
        }
        
        $account = Account::where('vendor_id', $vendor->id)->first();
        $balance = $account->balance ?? 0;
        
        if ($balance <= 0) {
            $message = "✅ Vendedor QUITE! Nao ha valores a pagar.\nTotal devido: 0,00 MT";
        } else {
            $message = "💰 Valor devido: " . number_format($balance, 2) . " MT";
        }
        
        return $this->sendSms($from, $message);
    }
    
    private function makePayment($vendor, $from, $amount)
    {
        // Validar valor
        if (!is_numeric($amount) || $amount <= 0) {
            return $this->sendSms($from, "❌ Valor invalido! Use: PAGAR 500");
        }
        
        if (!$vendor) {
            return $this->sendSms($from, "❌ Vendedor nao encontrado! Cadastre-se primeiro.");
        }
        
        $account = Account::where('vendor_id', $vendor->id)->first();
        
        if (!$account) {
            return $this->sendSms($from, "❌ Conta nao encontrada!");
        }
        
        // VERIFICAR SE JÁ ESTÁ QUITE (saldo = 0)
        if ($account->balance <= 0) {
            return $this->sendSms($from, "✅ Vendedor ja esta QUITE! Nao ha valores a pagar.");
        }
        
        // VERIFICAR SE O VALOR É MAIOR QUE O SALDO DEVIDO
        if ($account->balance < $amount) {
            return $this->sendSms($from, "❌ Valor maior que o devido! Valor devido: " . number_format($account->balance, 2) . " MT");
        }
        
        try {
            DB::beginTransaction();
            
            Transaction::create([
                'vendor_id' => $vendor->id,
                'account_id' => $account->id,
                'origin_channel_id' => $this->getOriginChannelId('sms'),
                'amount' => $amount,
                'status' => 'completed',
                'observacao' => 'Pagamento via SMS',
                'payment_date' => now(),
                'tenant_id' => $vendor->tenant_id
            ]);
            
            // Decrementar saldo (diminuir a dívida)
            $account->decrement('balance', $amount);
            
            DB::commit();
            
            $remaining = $account->balance;
            
            if ($remaining <= 0) {
                $message = "✅ Pagamento de " . number_format($amount, 2) . " MT realizado!\n🎉 Vendedor QUITE! Nada mais a pagar.";
            } else {
                $message = "✅ Pagamento de " . number_format($amount, 2) . " MT realizado!\n💰 Saldo restante: " . number_format($remaining, 2) . " MT";
            }
            
            return $this->sendSms($from, $message);
            
        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('SMS Payment Error: ' . $e->getMessage());
            return $this->sendSms($from, "❌ Erro ao processar pagamento. Tente novamente.");
        }
    }
    
    private function getStatement($vendor, $from)
    {
        if (!$vendor) {
            return $this->sendSms($from, "❌ Vendedor nao encontrado!");
        }
        
        $transactions = Transaction::where('vendor_id', $vendor->id)
            ->latest()
            ->take(5)
            ->get();
        
        $account = Account::where('vendor_id', $vendor->id)->first();
        $balance = $account->balance ?? 0;
        
        if ($transactions->isEmpty()) {
            $message = "📋 Nenhuma transacao encontrada.\n";
            $message .= $balance <= 0 ? "✅ Vendedor QUITE!" : "💰 Valor devido: " . number_format($balance, 2) . " MT";
            return $this->sendSms($from, $message);
        }
        
        $message = "📋 ULTIMAS 5 TRANSACOES:\n\n";
        foreach ($transactions as $t) {
            $date = $t->created_at->format('d/m/Y');
            $amount = number_format($t->amount, 2);
            $message .= "$date: Pagamento $amount MT\n";
        }
        
        if ($balance <= 0) {
            $message .= "\n✅ Vendedor QUITE!";
        } else {
            $message .= "\n💰 Valor devido: " . number_format($balance, 2) . " MT";
        }
        
        return $this->sendSms($from, $message);
    }
    
    private function sendHelp($from)
    {
        $message = "📱 COMANDOS DISPONIVEIS:\n\n";
        $message .= "💰 SALDO - Ver valor devido\n";
        $message .= "💸 PAGAR 500 - Pagar taxa\n";
        $message .= "📋 EXTRATO - Ver ultimas 5 transacoes\n";
        $message .= "❓ AJUDA - Ver este menu";
        
        return $this->sendSms($from, $message);
    }
    
    private function sendSms($to, $message)
    {
        return response($message, 200)
            ->header('Content-Type', 'text/plain');
    }
    
    private function getOriginChannelId($channelKey)
    {
        $channelMap = [
            'ussd' => 3,
            'sms' => 2,
            'cash' => 1,
            'transfer' => 4
        ];
        return $channelMap[$channelKey] ?? 2;
    }
}