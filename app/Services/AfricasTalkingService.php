<?php

namespace App\Services;

use AfricasTalking\SDK\AfricasTalking;
use Illuminate\Support\Facades\Log;

class AfricasTalkingService
{
    protected $sms;
    protected $from;

    public function __construct()
    {
        $username = env('AFRICASTALKING_USERNAME', 'sandbox');
        $apiKey = env('AFRICASTALKING_API_KEY');
        
        $at = new AfricasTalking($username, $apiKey);
        $this->sms = $at->sms();
$this->from = env('AFRICASTALKING_FROM', '17348');
    }

    public function sendSms($to, $message)
    {
        try {
            // Limpar o número (remover + se houver)
            $cleanTo = ltrim($to, '+');
            
            Log::info('Enviando SMS para: ' . $cleanTo);
            Log::info('Mensagem: ' . $message);
            
            $result = $this->sms->send([
                'to' => $cleanTo,
                'from' => $this->from,
                'message' => $message
            ]);
            
            Log::info('SMS enviado com sucesso:', (array)$result);
            return $result;
            
        } catch (\Exception $e) {
            Log::error('Erro ao enviar SMS: ' . $e->getMessage());
            return false;
        }
    }
}