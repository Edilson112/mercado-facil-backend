<?php

use Illuminate\Support\Facades\Route;
use App\Livewire\DashboardPrimaryLivewire;
use App\Livewire\VendorManagementLivewire;
use App\Livewire\QuiosqueRegistrarPagamento;
use App\Livewire\UserLivewire;
use App\Http\Controllers\PaymentController;
use App\Http\Controllers\VendorController;
use App\Http\Controllers\AccountController;

// Rotas de autenticação
Route::get('/login', function () {
    return view('auth.login');
})->name('login');

Route::post('/login', function () {
    $credentials = [
        'email' => request('login'),
        'password' => request('password')
    ];
    
    if (auth()->attempt($credentials)) {
        return redirect('/dashboard');
    }
    
    return back()->with('error', 'Credenciais inválidas');
});

// ✅ QUIOSQUE - Fora do auth para teste
Route::get('/quiosque', QuiosqueRegistrarPagamento::class)->name('quiosque');

// Rotas protegidas (exigem login)
Route::middleware(['auth'])->group(function () {
    Route::get('/', DashboardPrimaryLivewire::class)->name('dashboard');
    Route::get('/dashboard', DashboardPrimaryLivewire::class)->name('dashboard');
    Route::get('/vendedores', VendorManagementLivewire::class)->name('vendors.index');
    Route::post('/process-payment', [PaymentController::class, 'store'])->name('process-payment');
    Route::post('/reconcile-payment', [PaymentController::class, 'reconcile'])->name('reconcile-payment');
    Route::get('/accounts/{vendor_id}/balance', [AccountController::class, 'showBalance'])->name('account.balance');
    Route::get('/logout', [UserLivewire::class, 'logout'])->name('logout');

    // Transações
    Route::get('/transactions', function () {
        return view('transactions.index');
    })->name('transactions.index');

    Route::get('/transactions/create', function () {
        return view('transactions.create');
    })->name('transactions.create');

    // Relatórios
    Route::get('/reports/sales', function () {
        return view('reports.sales');
    })->name('reports.sales');

    Route::get('/reports/vendors', function () {
        return view('reports.vendors');
    })->name('reports.vendors');

    Route::get('/reports/financial', function () {
        return view('reports.financial');
    })->name('reports.financial');

    // Configurações
    Route::get('/users', function () {
        return view('users.index');
    })->name('users');

    Route::get('/origin-channels', function () {
        return view('origin-channels.index');
    })->name('origin-channels');

    Route::get('/profile', function () {
        return view('profile.index');
    })->name('profile');
});