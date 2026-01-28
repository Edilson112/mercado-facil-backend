<?php

namespace App\Livewire;

use Livewire\Component;
use Illuminate\Support\Facades\Hash;
use Livewire\Attributes\Rule;
use App\Models\User;
use Livewire\WithPagination;
use Livewire\Attributes\Url;

class VariableLivewire extends Component
{

    public function render()
    {
        return view('livewire.variable-livewire')->extends('main')->section('content');
    }
}
