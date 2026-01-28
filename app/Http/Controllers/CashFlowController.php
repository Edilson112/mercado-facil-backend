<?php

namespace App\Http\Controllers;

use App\Models\Tenant;
use App\Models\Transaction;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Response;
use PDF;

class CashFlowController extends Controller
{
    public function reportPDF( $start_date, $end_date, $user_id, $account_id)
    {
        $total_items = Transaction::whereBetween('date', [$start_date, $end_date])
            ->when($user_id != 0, function ($query) use($user_id) {
                return $query->where('user_id', $user_id);
            })
            ->when($account_id != 0, function ($query) use($account_id) {
                return $query->where('account_id', $account_id);
            })
            ->orderBy('date', 'asc')
            ->with('account')
            ->with('payment')
            ->get();

        $credit_loan_inflows    = 0;       // Entradas de Crédito/Empréstimos
        $credit_loan_outflows   = 0;       // Saídas de Crédito/Empréstimos
        $direct_bank_inflows    = 0;  // Entradas Bancárias Diretas
        $expense_outflows       = 0; // Saídas por Despesas
        $direct_bank_transfers  = 0;  // Transferências Bancárias Diretas
        foreach ($total_items as $item) {

            if($item->from === "payment"){
                $credit_loan_inflows += $item->amount;
                $credit_loan_inflows += $item->loan?->value_administrate_fee;
            }
            if($item->from === "expense"){
                $expense_outflows += $item->amount;
            }
            if($item->from === "loan"){
                $credit_loan_outflows += $item->amount;
            }
            //entrada directa de valor ou por transferencia
            if($item->from === "account"){
                if ($item->type == "1")
                    $direct_bank_inflows += $item->amount;
            }
            if($item->from === "user"){
                $direct_bank_inflows += $item->amount;
            }
            //fim entrada directa de valor ou por transferencia

            if($item->from === "account"){
                if ($item->type == "0")
                    $direct_bank_transfers += $item->amount;
            }
        }

        $data = [
            'tenant'    => Tenant::findOrFail(session('tenant_id')),
            'start_date'=> $start_date,
            'end_date'  => $end_date,
            'date'      => date('m/d/Y'),
            'items'     => $total_items,
            'credit_loan_inflows' => $credit_loan_inflows,
            'credit_loan_outflows' => $credit_loan_outflows,
            'direct_bank_inflows' => $direct_bank_inflows,
            'expense_outflows' => $expense_outflows,
            'direct_bank_transfers' => $direct_bank_transfers,
        ];

        $pdf = PDF::loadView('cash-flow-report', $data);
        $pdf->setPaper('A4');

        $output = $pdf->output();

        return Response::make($output, 200, [
            'Content-Type' => 'application/pdf',
            'Content-Disposition' => 'inline; filename=rel-entrada-saida.pdf',
        ]);
    }
}
