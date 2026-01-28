<?php

namespace App\Livewire;

use App\Models\Category;
use Livewire\Component;
use Illuminate\Support\Facades\Hash;
use Livewire\Attributes\Rule;
use App\Models\User;
use Livewire\WithPagination;
use Livewire\Attributes\Url;

class CategoryLivewire extends Component
{
    use WithPagination;

        public $id, $modal_mode = '';

        #[Url(as: 'procurar')]
        public $search = '';

        #[Rule('required|min:3')]
        public $email = '';

        #[Rule('required|min:3', as: 'nome', message: 'nao nao')]
        public $name = '';

        #[Rule('required|min:3', as: 'senha')]
        public $password = 'pass';

        public function store()
        {
            $validated = $this->validate();
            $validated['password'] = Hash::make($this->password);

            Category::updateOrCreate([
                'id' => $this->id,
            ], $validated);

            session()->flash('success', 'Dados gravados');
            $this->resetForm();
            $this->closeModel();
        }

        private function resetForm()
        {
            $this->resetExcept(['search']);
        }

        public function edit(User $item)
        {
            $this->id       = $item->id;
            $this->name     = $item->name;
            $this->email    = $item->email;

            $this->modal_mode = "Editar";
        }

        public function create()
        {
            $this->resetForm();
            $this->modal_mode = "Adicionar";
        }

        public function find(Category $item)
        {
            $this->id = $item->id;
            $this->name = $item->name;
        }

        public function delete(User $item)
        {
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
        return view('livewire.category-livewire',
           [
                'items' => User::where('name', 'like', "%{$this->search}%")->paginate(5),
           ]
        )->extends('main')->section('content');
    }
}
