<?php

namespace App\Http\Controllers;

use App\Models\Loan;
use App\Models\Payment;
use App\Models\Tenant;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Response;
use PDF;

class PaymentsReport extends Controller
{
    public function reportPDF( $start_date, $end_date, $user_id)
    {
        $allPayments = Payment::whereBetween('date', [$start_date, $end_date])
            ->whereHas('plan.loan.borrower', function ($query) use($user_id) {
                $query->when($user_id != 0, function ($q) use($user_id) {
                    $q->where('user_id', $user_id);
                });
            })
            ->select(
                'receipt_no',
                'date',
                \DB::raw('SUM(penalty) as total_penalty'),
                \DB::raw('SUM(amortization) as total_amortization'),
                \DB::raw('SUM(fees) as total_fees')
            )
            ->groupBy('receipt_no', 'date')
            ->orderBy('receipt_no', 'desc')
            ->get();

        $grandTotalPenalty = 0;
        $grandTotalAmortization = 0;
        $grandTotalFees = 0;

        foreach ($allPayments as $item) {
            $grandTotalPenalty += $item->total_penalty;
            $grandTotalAmortization += $item->total_amortization;
            $grandTotalFees += $item->total_fees;
        }
        $grandOverallTotal = $grandTotalPenalty + $grandTotalAmortization + $grandTotalFees;

        $data = [
            'tenant'    => Tenant::findOrFail(session('tenant_id')),
            'start_date'=> $start_date,
            'end_date'  => $end_date,
            'date_payment'=> 1,
            'date'      => date('m/d/Y'),
            'items'     => $allPayments,
            'grandOverallTotal' => $grandOverallTotal
        ];

        $pdf = PDF::loadView('payment-report', $data);
        $pdf->setPaper('A4');

        $output = $pdf->output();

        return Response::make($output, 200, [
            'Content-Type' => 'application/pdf',
            'Content-Disposition' => 'inline; filename=pagamentos.pdf',
        ]);
    }
}
