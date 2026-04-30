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
    
    Route::get('/logout', [UserLivewire::class, 'logout'])->name('logout');
});

Route::view('profile', 'profile')
    ->middleware(['auth'])
    ->name('profile');

require __DIR__ . '/auth.php';
