<?php

namespace App\Livewire;

use App\Models\Account;
use App\Models\Transaction;
use App\Rules\ValidDate;
use Illuminate\Support\Facades\Auth;
use Livewire\Component;
use Illuminate\Support\Facades\Hash;
use Livewire\Attributes\Rule;
use App\Models\User;
use Livewire\WithPagination;
use Livewire\Attributes\Url;

class AccountLivewire extends Component
{
    use WithPagination;

    public $id, $modal_mode = '', $nib = '', $value_to_add = '', $description, $account_id = '', $amount_to_transfer = '', $from_id = '';

    #[Url(as: 'procurar')]
    public $search = '';

    #[Rule('required', as: 'nome')]
    public $name = '';

    #[Rule('required', as: 'nr. de conta')]
    public $account_number = '';

    #[Rule('required', as: 'titular')]
    public $holder = '';

    public function store()
    {
        $validated = $this->validate();
        $validated['nib'] = $this->nib;

        Account::updateOrCreate([
            'id' => $this->id,
        ], $validated);

        session()->flash('success', 'Dados gravados');
        $this->resetForm();
        $this->closeModel();
    }

    public function saveBalance(){
        $this->validate(
            [
                'value_to_add' => 'required',
            ],
            [
                'value_to_add.required' => 'O campo valor a adicionar é obrigatório.',
            ]
        );

        Transaction::create([
            'from_id' => Auth::id(),
            'from' => 'user',
            'user_id' => Auth::id(),
            'account_id' => $this->account_id,
            'type' => '1',
            'amount' => $this->value_to_add,
            'date' => now(),
            'description' => $this->description,
            'from_type' => User::class,
        ]);

        session()->flash('success', 'Dados gravados');
        $this->closeModel();
        $this->resetForm();
    }

    public function saveTransfer(){
        $this->validate(
            [
                'amount_to_transfer' => 'required',
                'from_id' => 'required',
            ],
            [
                'amount_to_transfer.required' => 'O campo valor a adicionar é obrigatório.',
                'from_id.required' => 'O campo para é obrigatório.',
            ]
        );

        //movimento de saida
        Transaction::create([
            'from_id' => $this->from_id,
            'from' => 'account',
            'user_id' => Auth::id(),
            'account_id' => $this->account_id,
            'type' => '0',
            'amount' => $this->amount_to_transfer,
            'description' => $this->description,
            'date' => now(),
            'from_type' => Account::class,
        ]);

        //movimento de entrada
        Transaction::create([
            'from_id' => $this->account_id,
            'from' => 'account',
            'user_id' => Auth::id(),
            'account_id' => $this->from_id ,
            'type' => '1',
            'amount' => $this->amount_to_transfer,
            'date' => now(),
            'from_type' => Account::class,
        ]);

        session()->flash('success', 'Dados gravados');
        $this->closeModel();
        $this->resetForm();
    }

    private function resetForm()
    {
        $this->resetExcept(['search']);
    }

    public function edit(Account $item)
    {
        $this->id = $item->id;
        $this->name = $item->name;
        $this->account_number = $item->account_number;
        $this->nib = $item->nib;
        $this->holder = $item->holder;

        $this->modal_mode = "Editar";
    }

    public function transaction(Account $item){
        $this->account_id = $item->id;
    }

    public function create()
    {
        $this->resetForm();
        $this->modal_mode = "Adicionar";
    }

    public function find(Account $item)
    {
        $this->id = $item->id;
        $this->name = $item->name;
    }

    public function delete(Account $item)
    {
        foreach ($item->transactions as $transaction) {
            $transaction->delete();
        }
        $item->delete();
        session()->flash('delete', 'Dados apagados');
        $this->closeModel();
    }

    public function updatingSearch()
    {
        $this->resetPage();
    }

    public function closeModel()
    {
        $this->dispatch('closeModal');
    }

    public function render()
    {
        return view('livewire.account-livewire',
            [
                'items' => Account::where('name', 'like', "%{$this->search}%")->paginate(10),
                'accounts' => Account::get(),
            ]
        )->extends('main')->section('content');
    }
}
