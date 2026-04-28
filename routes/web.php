<?php

use Illuminate\Support\Facades\Route;
/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

use App\Livewire\UserLivewire;
use App\Livewire\ProfileLivewire;
use App\Livewire\VehicleLivewire;
use App\Livewire\RevenuesLivewire;
use App\Livewire\DashboardPrimaryLivewire;
use App\Livewire\Allocation;
use App\Livewire\Drivers;
use App\Livewire\ExpensesLivewire;
use App\Http\Controllers\InvoicePdf;
use App\Livewire\ContractGenerator;

Route::middleware(['auth'])->group(function () {
    Route::get('/', DashboardPrimaryLivewire::class)->name('dashboard');
    Route::get('/dashboard', DashboardPrimaryLivewire::class)->name('dashboard');

    Route::get('/utilizadores', UserLivewire::class)->name('user-livewire');

    Route::get('/veiculos', VehicleLivewire::class)->name('vehicles');

    Route::get('/alocacoes', Allocation::class)->name('allocation-livewire');

    Route::get('/condutores', Drivers::class)->name('drivers-livewire');

    Route::get('/receitas', RevenuesLivewire::class)->name('revenues-livewire');

    Route::get('/despesas', ExpensesLivewire::class)->name('expenses-livewire');

    Route::get('/perfil', ProfileLivewire::class)->name('profile-livewire'); 

    Route::get('/drivers/download/{id}', [InvoicePdf::class, 'generate'])->name('drivers.pdf');

    Route::get('/contratos', ContractGenerator::class)->name('contract-generator');

    Route::get('/generated-contracts/{id}/download', function ($id) {
        $c = \App\Models\GeneratedContract::findOrFail($id);
        $path = storage_path('app/contracts/' . $c->name);
        if (!file_exists($path)) {
            abort(404);
        }
        return response()->download($path, $c->name, ['Content-Type' => 'application/pdf']);
    })->name('generated-contracts.download');

    Route::get('/logout', [UserLivewire::class, 'logout'])->name('logout');
});

Route::view('profile', 'profile')
    ->middleware(['auth'])
    ->name('profile');

require __DIR__ . '/auth.php';
