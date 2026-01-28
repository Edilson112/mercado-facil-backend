<?php

namespace App\Http\Controllers;

use App\Models\Loan;
use App\Models\Tenant;
use App\Models\User;
use PDF;
use Illuminate\Support\Facades\Response;

class ReportController extends Controller
{
    public function reportPDF( $start_date, $end_date, $user_id)
    {
        $data = [
            'tenant'    => Tenant::findOrFail(session('tenant_id')),
            'start_date'=> $start_date,
            'end_date'  => $end_date,
            'date_payment'=> 1,
            'date'      => date('m/d/Y'),
            'items'     => Loan::whereBetween('loan_date', [$start_date, $end_date])->whereIn('status', [1, 2])
                ->whereHas('borrower', function ($query) use ($user_id) {
                    $query->when($user_id != 0, function ($q) use ($user_id) {
                        $q->where('user_id', $user_id);
                    });
                })
                ->with('borrower')->get(),
        ];

        $pdf = PDF::loadView('reportpdf', $data);
        $pdf->setPaper('A4');

        $output = $pdf->output();

        return Response::make($output, 200, [
            'Content-Type' => 'application/pdf',
            'Content-Disposition' => 'inline; filename=relatorio.pdf',
        ]);
    }
}
