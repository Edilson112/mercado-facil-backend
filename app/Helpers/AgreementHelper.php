<?php
use App\Models\Tenant;
use App\Models\Plan;
use App\Models\Loan;
use App\Models\Borrower;
use App\Models\Testimonial;
use App\Models\Guarantor;
use App\Models\Assurance;
use Carbon\Carbon;
use WGenial\NumeroPorExtenso\NumeroPorExtenso;

    //dados do mutuario
    if (!function_exists('nome_completo')) {
        function nome_completo($borrower_id, $loan_id)
        {
            return Borrower::find($borrower_id)->name;
        }
    }

    if (!function_exists('nuit')) {
        function nuit($borrower_id, $loan_id)
        {
            return Borrower::find($borrower_id)->nuit;
        }
    }

    if (!function_exists('genero')) {
        function genero($borrower_id, $loan_id)
        {
            return Borrower::find($borrower_id)->gender;
        }
    }

    if (!function_exists('data_de_nascimento')) {
        function data_de_nascimento($borrower_id, $loan_id)
        {
            return Borrower::find($borrower_id)->birth_date;
        }
    }

    if (!function_exists('estado_civil')) {
        function estado_civil($borrower_id, $loan_id)
        {
            return Borrower::find($borrower_id)->marital_status;
        }
    }

    if (!function_exists('nr_mutuario')) {
        function nr_mutuario($borrower_id, $loan_id)
        {
            $createdAt = Borrower::find($borrower_id)->created_at;
            if (!$createdAt) {
                return null;
            }

            $sequenceNumber = Borrower::where('created_at', '<=', $createdAt)->count();

            return sprintf('%05d', $sequenceNumber);
        }
    }

    if (!function_exists('catacto_principal')) {
        function catacto_principal($borrower_id, $loan_id)
        {
            return Borrower::find($borrower_id)->contact;
        }
    }

    if (!function_exists('catacto_alternativo')) {
        function catacto_alternativo($borrower_id, $loan_id)
        {
            return Borrower::find($borrower_id)->contact_alt;
        }
    }

    if (!function_exists('endereco')) {
        function endereco($borrower_id, $loan_id)
        {
            return Borrower::find($borrower_id)->address;
        }
    }

    if (!function_exists('numero_do_documento')) {
        function numero_do_documento($borrower_id, $loan_id)
        {
            return Borrower::find($borrower_id)->nr_document;
        }
    }

    if (!function_exists('data_da_emissao')) {
        function data_da_emissao($borrower_id, $loan_id)
        {
            return Borrower::find($borrower_id)->issue_date;
        }
    }

    if (!function_exists('naturalidade')) {
        function naturalidade($borrower_id, $loan_id)
        {
            return Borrower::find($borrower_id)->naturalness;
        }
    }

    if (!function_exists('nacionalidade')) {
        function nacionalidade($borrower_id, $loan_id)
        {
            return Borrower::find($borrower_id)->nationalness;
        }
    }

    if (!function_exists('nacionalidade')) {
        function nacionalidade($borrower_id, $loan_id)
        {
            return Borrower::find($borrower_id)->nationalness;
        }
    }

    if (!function_exists('profissao')) {
        function profissao($borrower_id, $loan_id)
        {
            return Borrower::find($borrower_id)->profession;
        }
    }

    if (!function_exists('testemunha')) {
        function testemunha($borrower_id, $loan_id)
        {
            return Testimonial::where('borrower_id', $borrower_id)->first()->name;
        }
    }

    //avalista
    if (!function_exists('avalista')) {
        function avalista($borrower_id, $loan_id)
        {
            return Guarantor::where('borrower_id', $borrower_id)->first()->name;
        }
    }

    if (!function_exists('avalista_profissao')) {
        function avalista_profissao($borrower_id, $loan_id)
        {
            return Guarantor::where('borrower_id', $borrower_id)->first()->profession;
        }
    }

    if (!function_exists('avalista_nuit')) {
        function avalista_nuit($borrower_id, $loan_id)
        {
            return Guarantor::where('borrower_id', $borrower_id)->first()->nuit;
        }
    }

    if (!function_exists('avalista_contacto')) {
        function avalista_contacto($borrower_id, $loan_id)
        {
            return Guarantor::where('borrower_id', $borrower_id)->first()->contact;
        }
    }

    if (!function_exists('avalista_nr_documento')) {
        function avalista_nr_documento($borrower_id, $loan_id)
        {
            return Guarantor::where('borrower_id', $borrower_id)->first()->nr_document;
        }
    }

    if (!function_exists('avalista_local_emissao')) {
        function avalista_local_emissao($borrower_id, $loan_id)
        {
            return Guarantor::where('borrower_id', $borrower_id)->first()->place_of_issue;
        }
    }

    if (!function_exists('avalista_data_emissao')) {
        function avalista_data_emissao($borrower_id, $loan_id)
        {
            return Guarantor::where('borrower_id', $borrower_id)->first()->issue_date;
        }
    }

    if (!function_exists('avalista_endereco')) {
        function avalista_endereco($borrower_id, $loan_id)
        {
            return Guarantor::where('borrower_id', $borrower_id)->first()->address;
        }
    }

    if (!function_exists('avalista_estado_civil')) {
        function avalista_estado_civil($borrower_id, $loan_id)
        {
            return Guarantor::where('borrower_id', $borrower_id)->first()->marital_status;
        }
    }
    //fim avalista

    if (!function_exists('mec')) {
        function mec($borrower_id, $loan_id)
        {
            return Guarantor::where('borrower_id', $borrower_id)->first()->mec;
        }
    }

    if (!function_exists('local_trabalho')) {
        function local_trabalho($borrower_id, $loan_id)
        {
            return Guarantor::where('borrower_id', $borrower_id)->first()->workplace;
        }
    }

    //fim dados do mutuario

//dados do emprestimo
    if (!function_exists('data_actual')) {
        function data_actual($borrower_id, $loan_id)
        {
            $province = Tenant::find( session('tenant_id') )->province;
            $date = Carbon::now()->locale('pt_BR')->isoFormat('DD [de] MMMM [de] YYYY');
            return $province . " aos, " . $date;
        }
    }

    if (!function_exists('nr_emprestimo')) {
        function nr_emprestimo($borrower_id, $loan_id)
        {
            return Loan::find($loan_id)->no_loans;
        }
    }

    if (!function_exists('valor_do_emprestimo')) {
        function valor_do_emprestimo($borrower_id, $loan_id)
        {
            return number_format(Loan::find($loan_id)->loan_amount, 2);
        }
    }

    if (!function_exists('taxa_de_juros_em_percentagem')) {
        function taxa_de_juros_em_percentagem($borrower_id, $loan_id)
        {
            return Loan::find($loan_id)->interest_rate;
        }
    }

    if (!function_exists('finaliadade_do_emprestimo')) {
        function finaliadade_do_emprestimo($borrower_id, $loan_id)
        {
            return Loan::find($loan_id)->purpose;
        }
    }

    if (!function_exists('taxa_de_juros_total')) {
        function taxa_de_juros_total($borrower_id, $loan_id)
        {
            return number_format(Loan::find($loan_id)->total_interest, 2);
        }
    }

    if (!function_exists('prestacao_mensal')) {
        function prestacao_mensal($borrower_id, $loan_id)
        {
            return number_format(Loan::find($loan_id)->installment_value, 2);
        }
    }

    if (!function_exists('nr_de_prestacoes')) {
        function nr_de_prestacoes($borrower_id, $loan_id)
        {
            return Loan::find($loan_id)->installment;
        }
    }

    if (!function_exists('taxa_administrativa_em_percentagem')) {
        function taxa_administrativa_em_percentagem($borrower_id, $loan_id)
        {
            return Loan::find($loan_id)->administrate_fee;
        }
    }

    if (!function_exists('taxa_administrativa_em_valor')) {
        function taxa_administrativa_em_valor($borrower_id, $loan_id)
        {
            return number_format(Loan::find($loan_id)->value_administrate_fee, 2);
        }
    }

    if (!function_exists('valor_total_emprestimo')) {
        function valor_total_emprestimo($borrower_id, $loan_id)
        {
            return number_format(Loan::find($loan_id)->total_loan_amount, 2);
        }
    }

    if (!function_exists('valor_entregue')) {
        function valor_entregue($borrower_id, $loan_id)
        {
            return number_format(Loan::find($loan_id)->value_customer, 2);
        }
    }

    if (!function_exists('data_de_inicio')) {
        function data_de_inicio($borrower_id, $loan_id)
        {
            return date('d/m/Y', strtotime( Loan::find($loan_id)->loan_date ));
        }
    }

    if (!function_exists('data_de_fim')) {
        function data_de_fim($borrower_id, $loan_id)
        {
            return date('d/m/Y', strtotime( Loan::find($loan_id)->loan_end_date ));
        }
    }

    //valores por extenso

        if (!function_exists('taxa_de_juros_total_por_extenso')) {
            function taxa_de_juros_total_por_extenso($borrower_id, $loan_id)
            {
                $extenso = new NumeroPorExtenso;
                $converter = Loan::find($loan_id)->total_interest;
                return str_replace("um mil", "mil", $extenso->converter($converter));
            }
        }

        if (!function_exists('valor_total_emprestimo_por_extenso')) {
            function valor_total_emprestimo_por_extenso($borrower_id, $loan_id)
            {
                $extenso = new NumeroPorExtenso;
                $converter = Loan::find($loan_id)->total_loan_amount;
                return str_replace("um mil", "mil", $extenso->converter($converter));
            }
        }

        if (!function_exists('valor_entregue_por_extenso')) {
            function valor_entregue_por_extenso($borrower_id, $loan_id)
            {
                $extenso = new NumeroPorExtenso;
                $converter = Loan::find($loan_id)->value_customer;
                return str_replace("um mil", "mil", $extenso->converter($converter));
            }
        }

        if (!function_exists('taxa_administrativa_por_extenso')) {
            function taxa_administrativa_por_extenso($borrower_id, $loan_id)
            {
                $extenso = new NumeroPorExtenso;
                $converter = Loan::find($loan_id)->value_administrate_fee;
                return str_replace("um mil", "mil", $extenso->converter($converter));
            }
        }

        if (!function_exists('valor_do_emprestimo_por_extenso')) {
            function valor_do_emprestimo_por_extenso($borrower_id, $loan_id)
            {
                $extenso = new NumeroPorExtenso;
                $converter = Loan::find($loan_id)->loan_amount;
                return str_replace("um mil", "mil", $extenso->converter($converter));
            }
        }

        if (!function_exists('prestacao_mensal_por_extenso')) {
            function prestacao_mensal_por_extenso($borrower_id, $loan_id)
            {
                $extenso = new NumeroPorExtenso;
                $converter = Loan::find($loan_id)->installment_value;
                return str_replace("um mil", "mil", $extenso->converter($converter));
            }
        }
    //fim de valores por extenso
//fim dos dados do emprestimo

//tabelas

    if (!function_exists('valor_total_bens_garantia')) {
        function valor_total_bens_garantia($borrower_id, $loan_id)
        {
            $assurance_total_amount = Assurance::where('borrower_id', $borrower_id)->sum('amount');
            return number_format($assurance_total_amount, 2);
        }
    }

    if (!function_exists('valor_total_bens_garantia_por_extenso')) {
        function valor_total_bens_garantia_por_extenso($borrower_id, $loan_id)
        {
            $extenso = new NumeroPorExtenso;
            $assurance_total_amount = Assurance::where('borrower_id', $borrower_id)->sum('amount');
            return str_replace("um mil", "mil", $extenso->converter($assurance_total_amount));
        }
    }

    if (!function_exists('tabela_de_bens_de_garantia')) {
        function tabela_de_bens_de_garantia($borrower_id, $loan_id)
        {
            $assurances = Assurance::where('borrower_id', $borrower_id)->get();
            $html = '<table style="font-size: 12px" class="table table-bordered">';
            $html .= '<tr><th class="p-1">#</th><th class="p-1">Descrição</th><th class="p-1">Preço estimado</th></tr>';
            $total = 0;
            foreach ($assurances as $key=>$assurance) {
                $html .= '<tr>';
                $html .= '<td class="p-1">' . $key + 1 . '</td>';
                $html .= '<td class="p-1">' . $assurance->description . '</td>';
                $html .= '<td class="p-1">' . number_format($assurance->amount, 2) . ' MT</td>';
                $html .= '</tr>';
                $total += $assurance->amount;
            }
            $html .= '<tr><td class="p-1" style="text-align: right;" colspan="2"><strong>Total</strong></td><td class="p-1">' . number_format($total, 2) . ' MT</td></tr>';
            $html .= '</table>';

            return $html;
        }
    }

if (!function_exists('tabela_de_contas_bancarias')) {
    function tabela_de_contas_bancarias($borrower_id, $loan_id)
    {
        $sccounts = \App\Models\Account::get();
        $html = '<table style="font-size: 12px; width: 60%;" class="table table-bordered">';
        $html .= '<tr><th class="p-1">Banco</th><th class="p-1">Titular</th>
                    <th class="p-1">Nr. de conta</th><th class="p-1">NIB</th>
                </tr>';
        $total = 0;
        foreach ($sccounts as $key=>$sccount) {
            $html .= '<tr>';
            $html .= '<td class="p-1">' . $sccount->name . '</td>';
            $html .= '<td class="p-1">' . $sccount->holder . '</td>';
            $html .= '<td class="p-1">' . $sccount->account_number . '</td>';
            $html .= '<td class="p-1">' . $sccount->nib . '</td>';
            $html .= '</tr>';
        }
        $html .= '</table>';

        return $html;
    }
}


    if (!function_exists('tabela_de_bens_de_garantia_completa')) {
        function tabela_de_bens_de_garantia_completa($borrower_id, $loan_id)
        {
            $assurances = Assurance::where('borrower_id', $borrower_id)->get();
            $html = '<table style="font-size: 12px" class="table table-bordered">';
            $html .= '<tr><th class="p-1">#</th><th class="p-1">Tipo de garantia</th><th class="p-1">Descrição</th><th class="p-1">Preço estimado</th></tr>';
            $total = 0;
            foreach ($assurances as $key=>$assurance) {
                $html .= '<tr>';
                $html .= '<td class="p-1">' . $key + 1 . '</td>';
                $html .= '<td class="p-1">' . $assurance->type . '</td>';
                $html .= '<td class="p-1">' . $assurance->description . '</td>';
                $html .= '<td class="p-1">' . number_format($assurance->amount, 2) . ' MT</td>';
                $html .= '</tr>';
                $total += $assurance->amount;
            }
            $html .= '<tr><td class="p-1" style="text-align: right;" colspan="3"><strong>Total</strong></td><td class="p-1">' . number_format($total, 2) . ' MT</td></tr>';
            $html .= '</table>';

            return $html;
        }
    }

    if (!function_exists('tabela_de_plano_de_amortizacao')) {
        function tabela_de_plano_de_amortizacao($borrower_id, $loan_id)
        {
            $plans = Plan::where('loan_id', $loan_id)
                ->whereIn('status', [0, 2])
                ->orderBy('date', 'asc')->get();
            $html = '<table style="font-size: 12px" class="table table-bordered">';
            $html .= '<tr><th class="p-1">#</th><th class="p-1">Data de pagamento</th><th class="p-1">Amortização</th><th class="p-1">Juros</th><th class="p-1">Prestação</th></tr>';
            $total = 0;
            foreach ($plans as $key=>$plan) {
                $html .= '<tr>';
                $html .= '<td class="p-1">' . $key + 1 . '</td>';
                $html .= '<td class="p-1">' . date('d/m/Y', strtotime($plan->date)) . '</td>';
                $html .= '<td class="p-1">' . number_format($plan->amortization, 2) . ' MT</td>';
                $html .= '<td class="p-1">' . number_format($plan->fees, 2) . ' MT</td>';
                $html .= '<td class="p-1">' . number_format($plan->installment - $plan->amount_paid, 2) . ' MT</td>';
                $html .= '</tr>';
                $total += $plan->installment - $plan->amount_paid;
            }
            $html .= '<tr><td class="p-1" style="text-align: right;" colspan="4"><strong>Total</strong></td><td class="p-1">' . number_format($total, 2) . ' MT</td></tr>';
            $html .= '</table>';

            return $html;
        }
    }

    if (!function_exists('logotipo')) {
        function logotipo($borrower_id, $loan_id)
        {
            $tenant = Tenant::find(session('tenant_id'));
            return '<img width="170" src="' . public_path('storage/'.$tenant->logo) . '"/>';
        }
    }
//fim de tabelas
    if (!function_exists('forma_pagamento')) {
        function forma_pagamento($borrower_id, $loan_id)
        {
            $form_payment = Loan::find($loan_id)->form_payment;

            $form_payment_name = "";
            if($form_payment === "3" || $form_payment === null || $form_payment === "5" || $form_payment === "7" || $form_payment === "8")
                $form_payment_name = "mês(es)";
            elseif($form_payment === "4")
                $form_payment_name = "quinzena(s)";
            elseif($form_payment === "2")
                $form_payment_name = "semana(s)";
            elseif($form_payment === "6")
                $form_payment_name = "5 em 5 dias";
            elseif($form_payment === "1")
                $form_payment_name = "dias";

            return $form_payment_name;
        }
    }

    if (!function_exists('forma_pagamento2')) {
        function forma_pagamento2($borrower_id, $loan_id)
        {
            $form_payment = Loan::find($loan_id)->form_payment;

            $form_payment_name = "";
            if($form_payment === "3" || $form_payment === null || $form_payment === "5" || $form_payment === "7" || $form_payment === "8")
                $form_payment_name = "mensal(is)";
            elseif($form_payment === "4")
                $form_payment_name = "quinzenal(is)";
            elseif($form_payment === "2")
                $form_payment_name = "semanal(is)";
            elseif($form_payment === "6")
                $form_payment_name = "5 em 5 dias";
            elseif($form_payment === "1")
                $form_payment_name = "diárias";

            return $form_payment_name;
        }
    }


