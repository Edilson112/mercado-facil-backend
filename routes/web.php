<?php

use App\Models\Tenant;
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

use App\Livewire\{
    UserLivewire,
    ProfileLivewire,



};

Route::middleware(['auth'])->group(function () {
    Route::get('/', \App\Livewire\DashboardPrimaryLivewire::class)->name('dashboard');
    Route::get('/dashboard', \App\Livewire\DashboardPrimaryLivewire::class)->name('dashboard');


    Route::get('/utilizadores', UserLivewire::class)->name('user-livewire');
    Route::get('/categoria', \App\Livewire\CategoryLivewire::class)->name('category-livewire');

    Route::get('/perfil', ProfileLivewire::class)->name('profile-livewire');

    Route::get('/logout', [UserLivewire::class, 'logout'])->name('logout');
});

Route::view('profile', 'profile')
    ->middleware(['auth'])
    ->name('profile');

require __DIR__ . '/auth.php';
