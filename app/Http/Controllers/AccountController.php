<?php

namespace App\Http\Controllers;

use App\Models\Account;
use App\Models\Transaction;
use Illuminate\Http\Request;

class AccountController extends Controller
{
    public function showBalance(int $vendor_id)
    {
        $account = Account::where('vendor_id', $vendor_id)->firstOrFail();

        return response()->json([
            'vendor_name' => $account->vendor->full_name,
            'balance'     => $account->balance,
            'history'     => Transaction::where('vendor_id', $vendor_id)
                                ->latest()
                                ->take(10)
                                ->get()
        ]);
    }
}