<?php

namespace App\Livewire;

use App\Models\Account;
use App\Models\Expense;
use App\Models\Reference;
use App\Models\Transaction;
use App\Rules\ValidDate;
use Illuminate\Support\Facades\Auth;
use Livewire\Component;
use Livewire\Attributes\Rule;
use App\Models\User;
use Livewire\WithPagination;
use Livewire\Attributes\Url;

class ExpenseLivewire extends Component
{
    use WithPagination;

    public $id, $modal_mode = '', $description = '', $store = '', $reference_id = '',
        $reference_options = [], $start_date, $end_date, $payer_id = '', $payer_id_filter = 0;

    #[Url(as: 'procurar')]
    public $search = '';

    #[Rule('required', as: 'valor gasto')]
    public $amount = '';

    #[Rule('required', as: 'despesa')]
    public $find_reference = '';

    #[Rule([
        'date' => [
            'required',
            'min:10',
            'max:10',
            new ValidDate,
        ],
    ],
        as: 'data da emissão'
    )]
    public $date = '';

    #[Rule('required', as: 'nr. de conta')]
    public $account_id = '';


    public function storeExpense()
    {
        $validated = $this->validate();

        if (!$this->reference_id) {
            $new_reference = Reference::create([
                'name' => $this->find_reference,
            ]);
            $this->reference_id = $new_reference->id;
        }
        $validated['date'] = date_to_save($this->date);
        $validated['reference_id'] = $this->reference_id;
        $validated['store'] = $this->store;
        $validated['description'] = $this->description;
        $validated['user_id'] = Auth::id();
        if ($this->payer_id === ""){
            $validated['payer_id'] = null;
        }else{
            $validated['payer_id'] = $this->payer_id;
        }

        $expense = Expense::updateOrCreate([
            'id' => $this->id,
        ], $validated);

        Transaction::updateOrCreate([
            'from_id' => $expense->id,
            'from' => 'expense',
        ],
            [
                'user_id' => Auth::id(),
                'account_id' => $this->account_id,
                'type' => '0',
                'amount' => $this->amount,
                'date' => date_to_save($this->date),
                'from_type' => Expense::class,
            ]
        );

        session()->flash('success', 'Dados gravados');
        $this->resetForm();
        $this->closeModel();
    }

    private function resetForm()
    {
        $this->resetExcept(['search', 'start_date', 'end_date']);
        $this->payer_id = "";
    }

    public function edit(Expense $item)
    {
        $this->id = $item->id;
        $this->reference_id = $item->reference_id;
        $this->find_reference = $item->reference->name;
        $this->date = date_to_show($item->date);
        $this->amount = $item->amount;
        $this->store = $item->store;
        $this->description = $item->description;
        $this->user_id = $item->user_id;

        if ($item->payer_id){
            $this->payer_id = $item->payer_id;
        }else{
            $this->payer_id = "";
        }


        $transaction = Transaction::where('from_id', $item->id)
            ->where('from_type', Expense::class)
            ->first();

        $this->account_id = $transaction->account_id ?? '';

        $this->modal_mode = "Editar";
    }

    public function create()
    {
        $this->resetForm();
        $this->modal_mode = "Adicionar";
    }

    public function find(Expense $item)
    {
        $this->id = $item->id;
//        $this->name = $item->name;
    }

    public function delete(Expense $item)
    {
        $item->transaction()->delete();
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

        $query = Expense::query()
            ->whereBetween('date', [
                date_to_save($this->start_date),
                date_to_save($this->end_date)
            ])
            ->where(function ($q) {
                $q->where('store', 'like', "%{$this->search}%")
                    ->orWhereHas('reference', function ($subQuery) {
                        $subQuery->where('name', 'like', "%{$this->search}%");
                    })
                    ->orWhere('amount', 'like', "%{$this->search}%");
            })
            ->when($this->payer_id_filter != 0, function ($query) {
                $query->where('payer_id', $this->payer_id_filter);
            })
            ->with('payer')
            ->with('reference')
            ->orderBy('date', 'desc')
            ->paginate(10);

        return view('livewire.expense-livewire',
            [
                'items' => $query,
                'accounts' => Account::get(),
                'users' => User::get(),
            ]
        )->extends('main')->section('content');
    }

    public function foundReference($reference_id)
    {
        $reference = Reference::findOrFail($reference_id);
        $this->find_reference = $reference->name;
        $this->reference_id = $reference_id;
    }

    public function updated($propertyName)
    {
        if ($propertyName == "find_reference") {
            $this->lookForReference();
            $this->reset(['reference_id']);
        }
    }

    public function resetFinded()
    {
        $this->reset(['reference_id', 'find_reference']);
    }

    public function mount()
    {
        $this->start_date = now()->subMonth()->format('d/m/Y');
        $this->end_date = now()->format('d/m/Y');
    }

    public function lookForReference()
    {
        if (strlen($this->find_reference) > 0) {
            $this->reference_options = Reference::where('name', 'LIKE', "%$this->find_reference%")->get();
        } else {
            $this->reference_options = [];
        }
    }
}
