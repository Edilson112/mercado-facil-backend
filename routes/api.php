<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Models\Vendor;
use App\Http\Controllers\PaymentController; 
use App\Models\Transaction;
use App\Models\Account;
use App\Models\User;
use App\Http\Controllers\DashboardController; 
use App\Http\Controllers\SmsController; 
use App\Http\Controllers\UssdController; 

// ========== ROTAS PÚBLICAS ==========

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
    
    // Buscar usuário no banco
    $user = User::where('email', $request->email)->first();
    
    if (!$user || !\Illuminate\Support\Facades\Hash::check($request->password, $user->password)) {
        return response()->json(['message' => 'Credenciais inválidas'], 401);
    }
    
    $token = $user->createToken('auth-token')->plainTextToken;
    
    return response()->json([
        'token' => $token,
        'user' => $user
    ]);
});

// ========== ROTAS DE VENDEDORES ==========

Route::get('/vendors', function () {
    $vendors = Vendor::with('account')->get();
    return response()->json([
        'data' => $vendors
    ]);
});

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

// ========== ROTAS DE TRANSAÇÕES ==========

Route::get('/transactions/list', function () {
    $transactions = Transaction::with('vendor')->latest()->get();
    return response()->json($transactions);
});

// Estatísticas do quiosque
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

// ========== ROTAS DE PAGAMENTO ==========

Route::post('/payments/cash', [PaymentController::class, 'cashPayment']);

// ========== ROTAS USSD e SMS ==========

Route::post('/ussd/callback', [UssdController::class, 'callback']);
Route::post('/sms/callback', [SmsController::class, 'callback']);

// ========== ROTAS DE UTILIZADORES ==========

// Listar utilizadores
Route::get('/users', function () {
    $users = User::all();
    return response()->json([
        'data' => $users
    ]);
});

// Criar utilizador
Route::post('/users', function (Request $request) {
    $request->validate([
        'name' => 'required|string|max:255',
        'email' => 'required|email|unique:users',
        'password' => 'required|min:6',
        'type' => 'required|in:admin,agent'
    ]);
    
    $user = User::create([
        'name' => $request->name,
        'email' => $request->email,
        'username' => $request->username,
        'contact' => $request->contact,
        'type' => $request->type,
        'password' => bcrypt($request->password),
        'tenant_id' => 1
    ]);
    
    return response()->json($user, 201);
});

// Atualizar utilizador
Route::put('/users/{id}', function (Request $request, $id) {
    $user = User::findOrFail($id);
    
    $request->validate([
        'name' => 'required|string|max:255',
        'email' => 'required|email|unique:users,email,' . $id,
        'type' => 'required|in:admin,agent'
    ]);
    
    $user->update([
        'name' => $request->name,
        'email' => $request->email,
        'username' => $request->username,
        'contact' => $request->contact,
        'type' => $request->type
    ]);
    
    if ($request->password) {
        $user->password = bcrypt($request->password);
        $user->save();
    }
    
    return response()->json($user);
});

// Desativar utilizador (soft delete)
Route::delete('/users/{id}', function ($id) {
    $user = User::findOrFail($id);
    $user->delete();
    return response()->json(['message' => 'Utilizador desativado com sucesso']);
});

// ========== ROTAS DO DASHBOARD ==========

Route::get('/dashboard/stats', [DashboardController::class, 'stats']);
Route::get('/vendors/overdue', [DashboardController::class, 'overdueVendors']);
Route::get('/reports/history', [DashboardController::class, 'reportHistory']);
Route::post('/reports/config', [DashboardController::class, 'saveReportConfig']);
Route::get('/reports/download/{id}', [DashboardController::class, 'downloadReport']);

// ========== ROTAS PROTEGIDAS (COM SANCTUM) ==========

Route::middleware('auth:sanctum')->group(function () {
    Route::get('/user', function (Request $request) {
        return $request->user();
    });
    
    // Dashboard stats com auth
    Route::get('/dashboard/stats-auth', function () {
        return response()->json([
            'totalVendors' => Vendor::count(),
            'totalBalance' => Account::sum('balance'),
            'todayTransactions' => Transaction::whereDate('created_at', today())->count()
        ]);
    });
});