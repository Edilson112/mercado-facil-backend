<?php

use App\Models\User;
use App\Models\Tenant;
use App\Providers\RouteServiceProvider;
use Illuminate\Auth\Events\Registered;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules;
use Livewire\Attributes\Layout;
use Livewire\Volt\Component;

new #[Layout('layouts.guest')] class extends Component
{
    public string $name = '';

    public string $email = '';

    public string $tenant_name = '';
    public string $contact = '';

    public string $password = '';

    public string $password_confirmation = '';

    public function register(): void
    {
        $validated = $this->validate([
            'name' => ['required', 'string', 'max:255'],
            'tenant_name' => ['required', 'string', 'max:255'],
            'contact' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:'.User::class],
            'password' => ['required', 'string', 'confirmed', Rules\Password::defaults()],
        ]);

        $validated['password'] = Hash::make($validated['password']);
        $validated['type'] = 'owner';

        $tenant = Tenant::create([
            'name'      =>  $validated['tenant_name'],
            'start_date'=> \Carbon\Carbon::now(),
            'end_date'  => \Carbon\Carbon::now()->addMonth(),
            'contact'   => $validated['contact'],
            'nr_sms'    => 50,
            'sender_name'=> "INFOMSG",
            'price'     => 1800,
        ]);
        $validated['tenant_id'] = $tenant->id;

        event(new Registered($user = User::create($validated)));

        auth()->login($user);

        $this->redirect(RouteServiceProvider::HOME, navigate: true);
    }
    protected $validationAttributes = [
        'name'   => 'nome',
        'password'   => 'senha',
        'contact'   => 'contacto',
        'tenant_name'   => 'nome da micricrédito',
    ];
}; ?>
<div>
        <form wire:submit="register">
        <!-- Name -->
        <div>
            <x-input-label for="tenant_name" :value="__('Nome da MICROCRÉDITO')" />
            <x-text-input wire:model="tenant_name" id="tenant_name" class="block mt-1 w-full" type="text" name="tenant_name" required autofocus autocomplete="tenant_name" />
            <x-input-error :messages="$errors->get('tenant_name')" class="mt-2" />
        </div>

        <div style="display: flex; gap: 20px;">

        <div class="mt-4">
            <x-input-label for="name" :value="__('Contacto')" />
            <x-text-input wire:model="contact" id="contact" class="block mt-1 w-full" type="text" name="contact" required autofocus autocomplete="contact" />
            <x-input-error :messages="$errors->get('contact')" class="mt-2" />
        </div>

        <div class="mt-4">
            <x-input-label for="name" :value="__('Nome')" />
            <x-text-input wire:model="name" id="name" class="block mt-1 w-full" type="text" name="name" required autofocus autocomplete="name" />
            <x-input-error :messages="$errors->get('name')" class="mt-2" />
        </div>
        </div>

        <!-- Email Address -->
        <div class="mt-4">
            <x-input-label for="email" :value="__('Email')" />
            <x-text-input wire:model="email" id="email" class="block mt-1 w-full" type="email" name="email" required autocomplete="username" />
            <x-input-error :messages="$errors->get('email')" class="mt-2" />
        </div>

        <!-- Password -->
        <div style="display: flex; gap: 20px;">
            <div>
                <div class="mt-4">
                    <x-input-label for="password" :value="__('Senha')" />

                    <x-text-input wire:model="password" id="password" class="block mt-1 w-full"
                                  type="password"
                                  name="password"
                                  required autocomplete="new-password" />

                    <x-input-error :messages="$errors->get('password')" class="mt-2" />
                </div>
            </div>
            <div>
                <!-- Confirm Password -->
                <div class="mt-4">
                    <x-input-label for="password_confirmation" :value="__('Confirme a senha')" />

                    <x-text-input wire:model="password_confirmation" id="password_confirmation" class="block mt-1 w-full"
                                  type="password"
                                  name="password_confirmation" required autocomplete="new-password" />

                    <x-input-error :messages="$errors->get('password_confirmation')" class="mt-2" />
                </div>
            </div>
        </div>

        <div class="flex items-center justify-end mt-4">
            <a class="underline text-sm text-gray-600 hover:text-gray-900 rounded-md focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500" href="{{ route('login') }}" wire:navigate>
                {{ __('Já registado?') }}
            </a>

            <x-primary-button class="ml-4">
                {{ __('Registar') }}
            </x-primary-button>
        </div>
    </form>

</div>
