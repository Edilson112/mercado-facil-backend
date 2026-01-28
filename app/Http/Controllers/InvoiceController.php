<?php

namespace App\Http\Controllers;

use App\Models\Account;
use App\Models\Loan;
use App\Models\Payment;
use App\Models\Tenant;
use PDF;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Response;

class InvoiceController extends Controller
{
    public function invoicePdf( $loan_id )
    {
        $data = [
            'tenant'    => Tenant::findOrFail(session('tenant_id')),
            'date'      => date('m/d/Y'),
            'items'     => Loan::where('id', $loan_id)->first(),
            'accounts'     => Account::get(),
        ];

        $pdf = PDF::loadView('invoice', $data);
        $pdf->setPaper('A4');

        $output = $pdf->output();

        return Response::make($output, 200, [
            'Content-Type' => 'application/pdf',
            'Content-Disposition' => 'inline; filename=fatura.pdf',
        ]);

    }
}
