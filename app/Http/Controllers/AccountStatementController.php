<?php

namespace App\Http\Controllers;

use App\Models\Account;
use App\Models\Tenant;
use App\Models\Transaction;
use Illuminate\Support\Facades\Response;
use PDF;

class AccountStatementController extends Controller
{
    public function statementPDF( $account_id )
    {
        $items = Transaction::where('account_id', $account_id)
        ->orderBy('date', 'asc')
        ->get();

        $saldo = 0;

        // Calcula o saldo acumulado
        $items->map(function ($item) use (&$saldo) {
            if ($item->type == "1") {
                $saldo += $item->amount;
            } else {
                $saldo -= $item->amount;
            }
            $item->saldo = $saldo;
            return $item;
        });

        $data = [
            'tenant'    => Tenant::findOrFail(session('tenant_id')),
            'date'      => date('m/d/Y'),
            'items'     => $items->sortByDesc('date')->values(),
            'account_name' => Account::find($account_id)->name,
            'balance' => transaction_calculation($account_id)
        ];

        $pdf = PDF::loadView('statement-report', $data);
        $pdf->setPaper('A4');

        $output = $pdf->output();

        return Response::make($output, 200, [
            'Content-Type' => 'application/pdf',
            'Content-Disposition' => 'inline; filename=extracto_' . Account::find($account_id)->name . '.pdf"',
        ]);

    }
}
