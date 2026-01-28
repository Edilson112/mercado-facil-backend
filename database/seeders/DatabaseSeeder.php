<?php

namespace Database\Seeders;

// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use App\Models\Account;
use App\Models\Borrower;
use App\Models\Loan;
use App\Models\Plan;
use App\Models\Risk;
use App\Models\Tenant;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $tenants = Tenant::get();
        foreach ($tenants as $tenant){

            $mutuarios = Borrower::where('tenant_id', $tenant->id)->get();
            foreach ($mutuarios as $mutuario){
                $emprestimos = Loan::where('borrower_id', $mutuario->id)->get();
                foreach ($emprestimos as $emprestimo){
                    $totalPago = Plan::where('loan_id', $emprestimo->id)
                        ->sum('amount_paid');
                    $amount_owed = $emprestimo->total_loan_amount - $totalPago;
                    $diasAtraso = Plan::where('loan_id', $emprestimo->id)
                        ->sum('days_delay');

                    $estado = null;
                    if($emprestimo->status == 1){
                        $estado = 'Activo';
                    }else if($emprestimo->status == 2){
                        $estado = 'Liquidado';
                    }

                    $date_of_birth = null;
                    if($mutuario->date_of_birth){
                        $date_of_birth = date_to_show($mutuario->date_of_birth);
                    }

                    $loan_date = null;
                    if($emprestimo->loan_date){
                        $loan_date = date_to_show($emprestimo->loan_date);
                    }

                    $loan_end_date = null;
                    if($emprestimo->loan_end_date){
                        $loan_end_date = date_to_show($emprestimo->loan_end_date);
                    }

                    $risco = Risk::create([
                        'tenant_id' => $tenant->id,
                        'borrower_name' => $mutuario->name,
                        'nr_document' => $mutuario->nr_document,
                        'nuit' => $mutuario->nuit,

                        'date_of_birth' => $date_of_birth,

                        'address' => $mutuario->address,
                        'contact' => $mutuario->contact,
                        'contact_alt' => $mutuario->contact_alt,
                        'customer_type' => 'Individual',
                        'amount_granted' => $emprestimo->loan_amount,
                        'interest_rate' => $emprestimo->interest_rate,

                        'grant_date' => $loan_date,

                        'settlement_date' => $loan_end_date,

                        'installments' => $emprestimo->installment,
                        'form_payment' => $emprestimo->form_payment,
                        'amount_owed' => $amount_owed,
                        'days_late' => $diasAtraso,
                        'credit_status' => $estado,
                        'share_all_info' => 0,
                    ]);
                }
            }

        }
        // \App\Models\User::factory(10)->create();

        // \App\Models\User::factory()->create([
        //     'name' => 'Test User',
        //     'email' => 'test@example.com',
        // ]);
    }
}
