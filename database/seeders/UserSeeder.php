<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Models\Tenant;
use App\Models\User;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $tenant = Tenant::create([
        'name' => 'Minha Empresa',
    ]);    

        User::create([
            'name'     => 'Administrador',
            'email'    => 'admin@fleetsync.com',
            'password' => Hash::make('password126'),
            'tenant_id' => $tenant->id,
            'type'     => 'admin',
        ]);
    }
}
