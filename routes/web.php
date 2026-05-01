<?php

use Illuminate\Support\Facades\Route;
use App\Livewire\DashboardPrimaryLivewire;
use App\Livewire\VendorManagementLivewire; // Nova: Para gerir vendedores
use App\Http\Controllers\PaymentController;
use App\Http\Controllers\VendorController;
use App\Http\Controllers\AccountController;
use App\Livewire\UserLivewire;

Route::middleware(['auth'])->group(function () {
    Route::get('/', DashboardPrimaryLivewire::class)->name('dashboard');
    Route::get('/dashboard', DashboardPrimaryLivewire::class)->name('dashboard');

    // Gestão de Vendedores (Interface Livewire para RN01 e RN03)
    Route::get('/vendedores', VendorManagementLivewire::class)->name('vendors.index');

    // Endpoints de Processamento (Podem ser POST via AJAX ou Form)
    Route::post('/process-payment', [PaymentController::class, 'store'])->name('process-payment');
    Route::post('/reconcile-payment', [PaymentController::class, 'reconcile'])->name('reconcile-payment');
    
    // Consulta de Saldo
    Route::get('/accounts/{vendor_id}/balance', [AccountController::class, 'showBalance'])->name('account.balance');

    Route::get('/logout', [UserLivewire::class, 'logout'])->name('logout');
});