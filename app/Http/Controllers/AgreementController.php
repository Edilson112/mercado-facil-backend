<?php

namespace App\Http\Controllers;

use App\Models\Agreement;
use App\Models\Borrower;
use App\Models\Loan;
use App\Models\Tenant;
use PDF;

class AgreementController extends Controller
{
    public function generatePDF($borrower_id, $agreement_id, $loan_id)
    {
        $borrower = Borrower::findOrFail($borrower_id);
        if ($borrower){
            $tenant = Tenant::findOrFail(session('tenant_id'));
            $agreement = Agreement::where('id', $agreement_id)->first()->agreement;

            $pattern = "/\[([^\]]+)\]/";

            preg_match_all($pattern, $agreement, $matches);

            $nomesDentroDosColchetes = $matches[1];

            foreach ($nomesDentroDosColchetes as $name) {
                $placeholder = "[$name]"; //$name = nome do metodo
                $function = function_exists($name) ? $name( $borrower_id, $loan_id ) : '';
                $agreement = str_replace($placeholder, $function, $agreement);
            }

            $data = [
                'agreement' => $agreement,
                'name' => $borrower->name,
                'tenant'    => Tenant::findOrFail(session('tenant_id')),
            ];

            $pdf = PDF::loadView('agreement-controller', $data)->setPaper('a4', 'portrait');
            return $pdf->stream( $borrower->name . '.pdf' );
        } else{
            return 0;
        }

    }
}
