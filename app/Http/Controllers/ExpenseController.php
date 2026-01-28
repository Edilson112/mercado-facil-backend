<?php

namespace App\Http\Controllers;

use App\Models\Expense;
use App\Models\Tenant;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Response;
use PDF;

class ExpenseController extends Controller
{
    public function expensePdf($start_date, $end_date)
    {
        $query = Expense::query()
            ->whereBetween('date', [
                $start_date,
                $end_date
            ])
            ->with('reference')
            ->orderBy('date', 'desc')
            ->get();

        $data = [
            'tenant'    => Tenant::findOrFail(session('tenant_id')),
            'start_date'=> $start_date,
            'end_date'  => $end_date,
            'date'      => date('m/d/Y'),
            'items'     => $query,
        ];

        $pdf = PDF::loadView('expense', $data);
        $pdf->setPaper('A4');

        $output = $pdf->output();

        return Response::make($output, 200, [
            'Content-Type' => 'application/pdf',
            'Content-Disposition' => 'inline; filename=despesas.pdf',
        ]);
    }
}
