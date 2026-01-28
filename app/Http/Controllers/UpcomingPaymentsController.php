<?php

namespace App\Http\Controllers;

use App\Models\Loan;
use App\Models\Plan;
use App\Models\Tenant;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Response;
use PDF;

class UpcomingPaymentsController extends Controller
{
    public function reportPDF($start_date, $end_date, $user_id)
    {
        $data = [
            'tenant' => Tenant::findOrFail(session('tenant_id')),
            'start_date' => $start_date,
            'end_date' => $end_date,
            'date' => date('m/d/Y'),
            'items' => Plan::whereBetween('date', [
                $start_date,
                $end_date
            ])->whereIn('status', [0, 2])
                ->whereHas('loan', function ($query) use ($user_id){
                    $query->where('status', 1)
                        ->whereHas('borrower', function ($q) use ($user_id){
                            $q->when($user_id != 0, function ($q2) use ($user_id){
                                $q2->where('user_id', $user_id);
                            });
                        });
                })
                ->with('loan', 'loan.borrower', 'payments')
                ->orderBy('date', 'asc')
                ->get()
        ];

        $pdf = PDF::loadView('upcoming-payments-pdf', $data);
        $pdf->setPaper('A4');

        $output = $pdf->output();

        return Response::make($output, 200, [
            'Content-Type' => 'application/pdf',
            'Content-Disposition' => 'inline; filename=PagamentosEsperados.pdf',
        ]);
    }
}
