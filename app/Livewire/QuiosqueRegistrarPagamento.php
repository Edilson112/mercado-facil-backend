<?php

namespace App\Livewire;

use App\Models\Vendor;
use App\Models\Transaction;
use App\Models\Account;
use Livewire\Component;

class QuiosqueRegistrarPagamento extends Component
{
    public $step = 1;
    public $searchType = 'nui';
    public $searchValue = '';
    public $vendor = null;
    public $valor = '';
    public $canal_pagamento = 'Dinheiro';
    public $periodo_referencia = 'Diário';
    public $categoria = 'Taxa de banca';
    public $observacao = '';
    public $loading = false;
    public $transaction_id = null;
    public $transaction_amount = null;
    public $vendor_name = null;

    public function buscarVendedor()
    {
        $this->validate([
            'searchValue' => 'required|min:3',
        ]);

        $this->loading = true;
        
        $query = Vendor::query()->with('account');
        
        if ($this->searchType === 'nui') {
            $query->where('nui', $this->searchValue);
        } elseif ($this->searchType === 'telefone') {
            $query->where('phone_number', $this->searchValue);
        } else {
            $query->where('full_name', 'like', "%{$this->searchValue}%");
        }
        
        $this->vendor = $query->first();
        
        if ($this->vendor) {
            $this->step = 2;
        } else {
            session()->flash('error', 'Vendedor não encontrado!');
        }
        
        $this->loading = false;
    }

    public function registrarPagamento()
    {
        $this->validate([
            'valor' => 'required|numeric|min:1',
        ]);

        $this->loading = true;
        
        try {
            $canalMap = [
                'Dinheiro' => 1,
                'SMS' => 2,
                'USSD' => 3,
                'Transferência' => 4
            ];
            
            $transaction = Transaction::create([
                'vendor_id' => $this->vendor->id,
                'amount' => $this->valor,
                'status' => 'completed',
                'origin_channel_id' => $canalMap[$this->canal_pagamento],
                'tenant_id' => $this->vendor->tenant_id,
                'mpesa_reference' => 'CASH_' . uniqid(),
                'observacao' => "Período: {$this->periodo_referencia} | Categoria: {$this->categoria} | {$this->observacao}",
                'payment_date' => now()
            ]);
            
            $account = Account::where('vendor_id', $this->vendor->id)->first();
            if ($account) {
                $account->increment('balance', $this->valor);
            }
            
            $this->transaction_id = $transaction->id;
            $this->transaction_amount = $this->valor;
            $this->vendor_name = $this->vendor->full_name;
            $this->step = 3;
            
            session()->flash('success', 'Pagamento registrado com sucesso!');
            
        } catch (\Exception $e) {
            session()->flash('error', 'Erro ao registrar pagamento: ' . $e->getMessage());
        }
        
        $this->loading = false;
    }

    public function voltar()
    {
        if ($this->step > 1) {
            $this->step--;
        }
    }

    public function novoPagamento()
    {
        $this->reset();
        $this->step = 1;
    }

    public function render()
    {
        return view('livewire.quiosque-registrar-pagamento')
            ->layout('main');
    }

    public function setSearchType($type)
{
    $this->searchType = $type;
    $this->searchValue = ''; // Limpa o campo ao mudar o tipo
    $this->vendor = null; // Reseta o vendedor
    $this->step = 1; // Volta para o passo 1
}
}