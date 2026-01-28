<?php

namespace App\Http\Controllers;

use App\Models\Account;
use App\Models\Loan;
use App\Models\Payment;
use App\Models\Plan;
use App\Models\Tenant;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Response;
use PDF;

class HistoricController extends Controller
{
    public function historicPDF( $loan_id )
    {
        $data = [
            'tenant'    => Tenant::findOrFail(session('tenant_id')),
            'date'      => date('m/d/Y'),
            'items'     => Plan::where('loan_id', $loan_id)->get(),
            'loan'      => Loan::where('id', $loan_id)->first(),
            'accounts'  => Account::get(),
        ];

        $pdf = PDF::loadView('historicpdf', $data);
        $pdf->setPaper('A4');

        $output = $pdf->output();

        return Response::make($output, 200, [
            'Content-Type' => 'application/pdf',
            'Content-Disposition' => 'inline; filename=recibo.pdf',
        ]);

    }
}
