<?php

namespace App\Http\Controllers;

use App\Models\Payment;
use App\Models\Tenant;
use Illuminate\Support\Facades\Response;
use PDF;

class ReceiptController extends Controller
{
    public function receiptPDF( $receipt_no, $date_pay )
    {
        $data = [
            'tenant'    => Tenant::findOrFail(session('tenant_id')),
            'receipt_no'=> $receipt_no,
            'date'      => date('m/d/Y'),
            'date_pay'      => $date_pay,
            'items'     => Payment::where('receipt_no', $receipt_no)->with('plan.loan.borrower')->get(),
        ];

        $pdf = PDF::loadView('receiptpdf', $data);
        $pdf->setPaper('A4');

        $output = $pdf->output();

        return Response::make($output, 200, [
            'Content-Type' => 'application/pdf',
            'Content-Disposition' => 'inline; filename=recibo.pdf',
        ]);
    }

    public function receiptPDFSimple( $receipt_no, $date_pay )
    {
        $data = [
            'tenant'    => Tenant::findOrFail(session('tenant_id')),
            'receipt_no'=> $receipt_no,
            'date'      => date('m/d/Y'),
            'date_pay'      => $date_pay,
            'items'     => Payment::where('receipt_no', $receipt_no)->with('plan.loan.borrower')->get(),
        ];

        $pdf = PDF::loadView('receiptpdfsimple', $data);
        $pdf->setPaper('A4');

        $output = $pdf->output();

        return Response::make($output, 200, [
            'Content-Type' => 'application/pdf',
            'Content-Disposition' => 'inline; filename=recibo-simples.pdf',
        ]);
    }
}
