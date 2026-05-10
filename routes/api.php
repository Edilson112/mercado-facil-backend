<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Models\Vendor;
use App\Http\Controllers\PaymentController; // ADD THIS
use App\Models\Transaction;
    use App\Models\Account;

// ========== ROTAS DE PAGAMENTO ==========

    // Estatísticas do quiosque

Route::get('/transactions/list', function () {
    $transactions = Transaction::with('vendor')->latest()->get();
    return response()->json($transactions);
}); // sem middleware


Route::post('/payments/cash', [PaymentController::class, 'cashPayment']);

Route::post('/ussd/callback', [App\Http\Controllers\UssdController::class, 'callback']);




Route::post('/sms/callback', [App\Http\Controllers\SmsController::class, 'callback']);

// Rota de pagamento em dinheiro
Route::post('/payments/cash', [App\Http\Controllers\PaymentController::class, 'cashPayment']);

// Buscar vendedor por NUI
Route::get('/vendors/nui/{nui}', function ($nui) {
    $vendor = Vendor::with('account')->where('nui', $nui)->first();
    
    if (!$vendor) {
        return response()->json(['message' => 'Vendedor não encontrado'], 404);
    }
    
    return response()->json($vendor);
});

// Buscar vendedor por telefone
Route::get('/vendors/phone/{phone}', function ($phone) {
    $vendor = Vendor::with('account')->where('phone_number', $phone)->first();
    
    if (!$vendor) {
        return response()->json(['message' => 'Vendedor não encontrado'], 404);
    }
    
    return response()->json($vendor);
});

// Buscar vendedor por nome
Route::get('/vendors/search', function (Request $request) {
    $name = $request->get('name');
    $vendor = Vendor::with('account')
        ->where('full_name', 'like', "%{$name}%")
        ->first();
    
    if (!$vendor) {
        return response()->json(['message' => 'Vendedor não encontrado'], 404);
    }
    
    return response()->json($vendor);
});

// Rota de teste
Route::get('/test', function () {
    return response()->json(['message' => 'API funcionando!']);
});

// Login
Route::post('/login', function (Request $request) {
    $request->validate([
        'email' => 'required|email',
        'password' => 'required',
    ]);
    
    return response()->json([
        'token' => 'test-token-' . uniqid(),
        'user' => [
            'id' => 1,
            'name' => 'Usuário Teste',
            'email' => $request->email,
            'type' => 'admin'
        ]
    ]);
});

Route::get('/kiosk/stats', function () {
    
    
    $todayCount = Transaction::whereDate('created_at', today())->count();
    $totalAmount = Transaction::sum('amount');
    $todayAmount = Transaction::whereDate('created_at', today())->sum('amount');
    
    return response()->json([
        'today_count' => $todayCount,
        'total_amount' => $totalAmount,
        'today_amount' => $todayAmount,
        'goal' => 100000,
        'trend' => null
    ]);
});

// Rotas protegidas
Route::middleware('auth:sanctum')->group(function () {
    Route::get('/user', function (Request $request) {
        return $request->user();
    });
    
    Route::get('/dashboard/stats', function () {
        return response()->json([
            'totalVendors' => 0,
            'totalBalance' => 0,
            'todayTransactions' => 0
        ]);
    });





    
});
