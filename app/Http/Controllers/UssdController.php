<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Vendor;
use App\Models\Account;
use App\Models\Transaction;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class UssdController extends Controller
{
    public function callback(Request $request)
    {
        // Log para debug
        Log::info('USSD Request:', $request->all());
        
        // Receber dados da Africa's Talking
        $sessionId = $request->input('sessionId');
        $phoneNumber = $request->input('phoneNumber');
        $text = $request->input('text', ''); // Ex: "1*2*500"
        
        // Remover o código USSD se necessário
        $text = preg_replace('/#/', '', $text);
        
        // Separar os inputs
        $inputs = explode('*', $text);
        $level = count($inputs); // Nível do menu
        
        Log::info('USSD Level: ' . $level);
        Log::info('USSD Inputs: ' . json_encode($inputs));
        
        // Buscar vendedor pelo telefone
        $vendor = Vendor::where('phone_number', $phoneNumber)->first();
        
        // Menu principal (nível 0)
        if ($text == "") {
            $response = "CON Olá! Seja bem-vindo!\n";
            $response .= "Escolha uma opção:\n";
            $response .= "1. Ver Valor Devido\n";
            $response .= "2. Pagar Taxa\n";
            $response .= "3. Ver Extrato\n";
            $response .= "0. Sair";
            
            return response($response)->header('Content-Type', 'text/plain');
        }
        
        // Nível 1 - Primeira escolha
        if ($level == 1) {
            switch ($inputs[0]) {
                case '1':
                    // Ver valor devido
                    if (!$vendor) {
                        return response("END Vendedor não encontrado!")->header('Content-Type', 'text/plain');
                    }
                    
                    $balance = $vendor->account->balance ?? 0;
                    if ($balance <= 0) {
                        $response = "END ✅ Vendedor QUITE! Nao ha valores a pagar.";
                    } else {
                        $response = "END 💰 Valor devido: " . number_format($balance, 2) . " MT";
                    }
                    break;
                    
                case '2':
                    // Pagar taxa - solicitar valor
                    if (!$vendor) {
                        return response("END Vendedor não encontrado!")->header('Content-Type', 'text/plain');
                    }
                    
                    $balance = $vendor->account->balance ?? 0;
                    if ($balance <= 0) {
                        $response = "END ✅ Vendedor ja esta QUITE! Nao ha valores a pagar.";
                    } else {
                        $response = "CON Digite o valor da taxa (MT):\n";
                        $response .= "Valor devido: " . number_format($balance, 2) . " MT\n";
                        $response .= "Exemplo: 500";
                    }
                    break;
                    
                case '3':
                    // Ver extrato
                    if (!$vendor) {
                        return response("END Vendedor não encontrado!")->header('Content-Type', 'text/plain');
                    }
                    
                    $transactions = Transaction::where('vendor_id', $vendor->id)
                        ->latest()
                        ->take(5)
                        ->get();
                    
                    $balance = $vendor->account->balance ?? 0;
                    
                    if ($transactions->isEmpty()) {
                        $response = "END 📋 Nenhuma transação encontrada.\n";
                        $response .= $balance <= 0 ? "✅ Vendedor QUITE!" : "💰 Valor devido: " . number_format($balance, 2) . " MT";
                    } else {
                        $response = "END 📋 ULTIMAS 5 TRANSACOES:\n";
                        foreach ($transactions as $t) {
                            $date = $t->created_at->format('d/m/Y H:i');
                            $amount = number_format($t->amount, 2);
                            $response .= "$date - Pagamento $amount MT\n";
                        }
                        if ($balance <= 0) {
                            $response .= "\n✅ Vendedor QUITE!";
                        } else {
                            $response .= "\n💰 Valor devido: " . number_format($balance, 2) . " MT";
                        }
                    }
                    break;
                    
                case '0':
                    $response = "END Obrigado! Até logo.";
                    break;
                    
                default:
                    $response = "END Opção inválida! Tente novamente.";
            }
            
            return response($response)->header('Content-Type', 'text/plain');
        }
        
        // Nível 2 - Processar pagamento
        if ($level == 2 && $inputs[0] == '2') {
            $amount = $inputs[1];
            
            Log::info('Processing payment - Amount: ' . $amount);
            
            // Validar valor
            if (!is_numeric($amount) || $amount <= 0) {
                return response("END Valor inválido! Digite um número positivo.")->header('Content-Type', 'text/plain');
            }
            
            if (!$vendor) {
                return response("END Vendedor não encontrado!")->header('Content-Type', 'text/plain');
            }
            
            $account = Account::where('vendor_id', $vendor->id)->first();
            
            if (!$account) {
                return response("END Conta não encontrada!")->header('Content-Type', 'text/plain');
            }
            
            Log::info('Valor devido atual: ' . $account->balance);
            
            // VERIFICAR SE JÁ ESTÁ QUITE (saldo = 0)
            if ($account->balance <= 0) {
                return response("END ✅ Vendedor ja esta QUITE! Nao ha valores a pagar.")->header('Content-Type', 'text/plain');
            }
            
            // VERIFICAR SE O VALOR É MAIOR QUE O SALDO DEVIDO
            if ($account->balance < $amount) {
                return response("END ❌ Valor maior que o devido! Valor devido: " . number_format($account->balance, 2) . " MT")->header('Content-Type', 'text/plain');
            }
            
            try {
                DB::beginTransaction();
                
                $originChannelId = $this->getOriginChannelId('ussd');
                Log::info('Origin Channel ID: ' . $originChannelId);
                
                // Verificar se o origin_channel_id existe
                $channelExists = DB::table('origin_channels')->where('id', $originChannelId)->exists();
                if (!$channelExists) {
                    Log::error('Origin channel not found: ' . $originChannelId);
                    return response("END Canal de pagamento não configurado. Contate o suporte.")->header('Content-Type', 'text/plain');
                }
                
                // Criar transação
                $transaction = Transaction::create([
                    'vendor_id' => $vendor->id,
                    'account_id' => $account->id,
                    'origin_channel_id' => $originChannelId,
                    'amount' => $amount,
                    'status' => 'completed',
                    'observacao' => 'Pagamento via USSD',
                    'payment_date' => now(),
                    'tenant_id' => $vendor->tenant_id
                ]);
                
                Log::info('Transação criada: ' . $transaction->id);
                
                // Diminuir saldo (valor devido)
                $account->decrement('balance', $amount);
                
                DB::commit();
                
                $remaining = $account->balance;
                
                if ($remaining <= 0) {
                    $response = "END ✅ Pagamento de " . number_format($amount, 2) . " MT realizado!\n🎉 Vendedor QUITE! Nada mais a pagar.";
                } else {
                    $response = "END ✅ Pagamento de " . number_format($amount, 2) . " MT realizado!\n💰 Saldo restante: " . number_format($remaining, 2) . " MT";
                }
                
                return response($response)->header('Content-Type', 'text/plain');
                
            } catch (\Exception $e) {
                DB::rollBack();
                Log::error('USSD Payment Error: ' . $e->getMessage());
                Log::error('USSD Payment Error Line: ' . $e->getLine());
                return response("END ❌ Erro ao processar pagamento. Tente novamente.")->header('Content-Type', 'text/plain');
            }
        }
        
        // Se chegou aqui, algo deu errado
        $response = "END Opção inválida!";
        return response($response)->header('Content-Type', 'text/plain');
    }

    private function getOriginChannelId($channelKey)
    {
        $channelMap = [
            'ussd' => 3,
            'sms' => 2,
            'cash' => 1,
            'transfer' => 4
        ];
        return $channelMap[$channelKey] ?? 3;
    }
}