<?php

namespace App\Livewire;

use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Redirect;
use Illuminate\Support\Str;
use Livewire\Component;
use Illuminate\Support\Facades\Hash;
use Livewire\Attributes\Rule;
use App\Models\User;
use Livewire\WithPagination;
use Livewire\Attributes\Url;

class UserLivewire extends Component
{
    use WithPagination;

    public $id, $modal_mode = '', $disabled = false, $disabled_email = false;

    #[Url(as: 'procurar')]
    public $search = '';

    public $username = '';

    public $name = '';

    public $email = '';

    public $password = '';

    public $type = '';

    public $contact = '';

    public $rules = [];

    public function store()
    {
        if ($this->modal_mode === "Editar"){
            $validated = $this->validate(
                [
                    'username' => 'required|min:3',
                    'email' => 'required|min:5',
                    'name' => 'required',
                    'type' => 'required',
                    'password' => 'required',
                    'contact' => [
                        'required',
                        'min:9',
                        'max:9',
                        'starts_with:82,83,84,85,86,87'
                    ],
                ],
                [
                    'username.required' => 'O campo nome do utilizador é obrigatório.',
                    'email.required' => 'O campo nome do email é obrigatório.',
                    'email.min' => 'O campo email deve ter pelo menos :min caracteres.',
                    'name.required' => 'O campo nome é obrigatório.',
                    'type.required' => 'O campo tipo de utlizador é obrigatório.',
                    'password.required' => 'O campo mensagem é obrigatório.',
                    'contact.required' => 'O campo contacto é obrigatório.',
                    'username.min' => 'O campo nome do utilizador deve ter pelo menos :min caracteres.',
                    'contact.min' => 'O campo contacto deve ter pelo menos :min caracteres.',
                    'contact.max' => 'O campo contacto deve ter no máximo :max caracteres.',
                    'contact.starts_with' => 'O campo contacto deve ter as iniciais :starts_with.',
                ]
            );
        }else{
            $validated = $this->validate(
                [
                    'username' => 'required|min:3|unique:users',
                    'email' => 'required|min:5|unique:users',
                    'name' => 'required',
                    'type' => 'required',
                    'password' => 'required',
                    'contact' => [
                        'required',
                        'min:9',
                        'max:9',
                        'starts_with:82,83,84,85,86,87'
                    ],
                ],
                [
                    'username.unique' => 'Por favor, escolha um nome do utilizador diferente.',
                    'username.required' => 'O campo nome do utilizador é obrigatório.',
                    'email.unique' => 'Por favor, escolha um email diferente.',
                    'email.required' => 'O campo email é obrigatório.',
                    'email.min' => 'O campo email deve ter pelo menos :min caracteres.',
                    'name.required' => 'O campo nome é obrigatório.',
                    'type.required' => 'O campo tipo de utlizador é obrigatório.',
                    'password.required' => 'O campo mensagem é obrigatório.',
                    'contact.required' => 'O campo contacto é obrigatório.',
                    'username.min' => 'O campo nome do utilizador deve ter pelo menos :min caracteres.',
                    'contact.min' => 'O campo contacto deve ter pelo menos :min caracteres.',
                    'contact.max' => 'O campo contacto deve ter no máximo :max caracteres.',
                    'contact.starts_with' => 'O campo contacto deve ter as iniciais :starts_with.',
                ]
            );
        }
        $validated['password'] = Hash::make($this->password);

        User::updateOrCreate([
            'id' => $this->id,
        ], $validated);

        $message = "Credenciais para o acesso ao sistema LG: Nome do utilizador: username e senha: password";
        $message = str_replace("username", $this->email . ' ou ' . $this->username, $message);
        $message = str_replace("password", $this->password, $message);

        send_sms($this->name, $this->contact, $message, $this->password,
            $this->username, session('tenant_id'), 2);

        session()->flash('success', 'Dados gravados');
        $this->resetForm();
        $this->closeModel();
    }

    public function generatePassword(){
        $this->password = Str::password(8, true, true, false, false);
    }

    public function mount()
    {
        $this->generatePassword();
    }

    private function resetForm()
    {
        $this->resetExcept(['search', 'password']);
    }

    public function edit(User $item)
    {
        $this->id = $item->id;
        $this->name = $item->name;
        $this->email = $item->email;
        $this->contact = $item->contact;
        $this->username = $item->username;
        $this->type = $item->type;

        $this->modal_mode = "Editar";

        if ($this->username){
            $this->disabled = true;
        }
        if ($this->email){
            $this->disabled_email = true;
        }
    }

    public function create()
    {
        $this->resetForm();
        $this->modal_mode = "Adicionar";
    }

    public function find(User $item)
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
        return view('livewire.user-livewire',
            [
                'items' => User::where('name', 'like', "%{$this->search}%")->paginate(10),
            ]
        )->extends('main')->section('content');
    }

    public function logout()
    {
        Auth::logout();
        session()->forget('tenant_id');
        return Redirect::to('/');
    }

    public function limitCharacters(){
        $this->contact = substr($this->contact, 0, 9);
    }
}
