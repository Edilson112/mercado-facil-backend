<?php

use App\Models\MessageSent;
use App\Models\Payment;
use App\Models\Plan;
use App\Models\Loan;
use App\Models\Tenant;
use App\Models\Transaction;
use Carbon\Carbon;

//novos metodos
if (!function_exists('list_payment_methods')) {
    function list_payment_methods()
    {
        return ['Numerário', 'M-Pesa', 'E-Mola', 'BIM', 'BCI', 'ABSA'];
    }
}

if (!function_exists('penalty_by_loan')) {
    function penalty_by_loan($loan_id)
    {
        return Plan::where("loan_id", $loan_id)->sum("penalty");
    }
}

// pega o valor total do emprestimo +  o juros de mora - o valor que ja foi pago (o valor vem dos planos de amortizacao)
if (!function_exists('total_debt')) {
    function total_debt($loan_id, $total_loan_amount)
    {
        $sum_penalty = Plan::where("loan_id", $loan_id)
            ->where('status', '!=', 3)->sum("penalty");

        $sum_installment = Plan::where("loan_id", $loan_id)
            ->where('status', '!=', 3)->sum("installment");

        $sum_amount_paid = Plan::where("loan_id", $loan_id)
            ->where('status', '!=', 3)
            ->sum("amount_paid");

        $total_debt = ((double)$sum_installment + (double)$sum_penalty) - (double)$sum_amount_paid;

        if ($total_debt <= 0) {
            $total_debt = 0;
        }
        return $total_debt;
    }
}

//pegar valor pago por loan_id
if (!function_exists('amount_paid')) {
    function amount_paid($loan_id)
    {
        return Plan::where("loan_id", $loan_id)->sum("amount_paid");
    }
}

//pegar so o primeiro nome
if (!function_exists('first_name')) {
    function first_name($name)
    {
        $indice_primeiro_espaco = strpos($name, ' ');
        $primeiro_nome = substr($name, 0, $indice_primeiro_espaco);
        return $primeiro_nome;
    }
}

//calculo de totais para capital
//total disponibilizado
if (!function_exists('total_disbursed')) {
    function total_disbursed($start_date, $end_date)
    {
//        return Loan::whereBetween('loan_date', [$start_date, $end_date])->where('status', 1)->sum('loan_amount');

        $total_loans = 0;
        $loans = Loan::whereBetween('loan_date', [$start_date, $end_date])->whereIn('status', [1, 2])->get();
        foreach ($loans as $loan){
            if($loan->restructured === 1){
                $restructured_loan = Loan::whereBetween('loan_date', [$start_date, $end_date])
                    ->whereIn('status', [1, 2])
                    ->where('id', $loan->restructured_loan_id)
                    ->first();
                if ($restructured_loan) {
                    if ($restructured_loan->loan_amount > $loan->loan_amount){
                        $total_loans += $restructured_loan->loan_amount;
                    }else{
                        $total_loans += $loan->loan_amount;
                    }
                }else{
                    $total_loans += $loan->loan_amount;
                }

            }else{
                if ($loan->parent_loan_id === null){
                    $total_loans += $loan->loan_amount;
                }
            }
        }
        return $total_loans;
    }
}
//total Reembolsado
if (!function_exists('total_refunded')) {
    function total_refunded($start_date, $end_date)
    {
        return Payment::whereBetween('date', [$start_date, $end_date])->sum("amortization");
    }
}
//valor em dívida
if (!function_exists('total_in_debt')) {
    function total_in_debt($start_date, $end_date)
    {
        $total_disbursed = total_disbursed($start_date, $end_date);
        $total_refunded = total_refunded($start_date, $end_date);
        return $total_disbursed - $total_refunded;
    }
}

//calculo de totais para juros
//total de juros
if (!function_exists('total_interest')) {
    function total_interest($start_date, $end_date)
    {
//            return Loan::whereBetween('loan_date', [$start_date, $end_date])->whereIn('status', [1, 2])->with("plans")->sum("total_interest");
        $loans = Loan::whereBetween('loan_date', [$start_date, $end_date])->whereIn('status', [1, 2])->with("plans")->get();
        $total_interest = 0;

        foreach ($loans as $loan) {
            foreach ($loan->plans as $plan) {
//                $total_interest += ($plan->installment + $plan->penalty) - $plan->amount_paid;
                $total_interest += $plan->fees;
            }
        }
        return $total_interest;
    }
}
//total Reembolsado em juros
if (!function_exists('total_interest_refunded')) {
    function total_interest_refunded($start_date, $end_date)
    {
        return Payment::whereBetween('date', [$start_date, $end_date])->sum("fees");
    }
}
//valor em dívida
if (!function_exists('total_interest_in_debt')) {
    function total_interest_in_debt($start_date, $end_date)
    {
        $total_interest = total_interest($start_date, $end_date);
        $total_interest_refunded = total_interest_refunded($start_date, $end_date);
        return $total_interest - $total_interest_refunded;
    }
}

//calculo de totais para juros de mora
//total de juros
if (!function_exists('total_penalty')) {
    function total_penalty($start_date, $end_date)
    {
//            return Plan::whereBetween('date', [$start_date, $end_date])->whereIn('status', [1, 2])->sum("penalty"); //soma todos os juros de mora do periodo
        $loans = Loan::whereBetween('loan_date', [$start_date, $end_date])->whereIn('status', [1, 2])->with("plans")->get();
        $total_penalty = 0;

        foreach ($loans as $loan) {
            foreach ($loan->plans as $plan) {
                $total_penalty += $plan->penalty;
            }
        }
        return $total_penalty;
    }
}
//total Reembolsado em juros de mora
if (!function_exists('total_penalty_refunded')) {
    function total_penalty_refunded($start_date, $end_date)
    {
        return Payment::whereBetween('date', [$start_date, $end_date])->sum("penalty");
    }
}
//valor em dívida
if (!function_exists('total_penalty_in_debt')) {
    function total_penalty_in_debt($start_date, $end_date)
    {
        $total_penalty = total_penalty($start_date, $end_date);
        $total_penalty_refunded = total_penalty_refunded($start_date, $end_date);
        return $total_penalty - $total_penalty_refunded;
    }
}

//calculo de totais para valores totais
//total de juros
if (!function_exists('total_period')) {
    function total_period($start_date, $end_date)
    {
        //soma todos os total_loan_amount do periodo
        $total_disbursed = total_disbursed($start_date, $end_date);
        $total_interest = total_interest($start_date, $end_date);
        $total_penalty = total_penalty($start_date, $end_date);//todos os juros do periodo
        return $total_disbursed + $total_interest + $total_penalty;
    }
}
//total Reembolsado em juros de mora
if (!function_exists('total_period_refunded')) {
    function total_period_refunded($start_date, $end_date)
    {
        $total_refunded = total_refunded($start_date, $end_date);
        $total_penalty_refunded = total_penalty_refunded($start_date, $end_date);
        $total_interest_refunded = total_interest_refunded($start_date, $end_date);
        return $total_refunded + $total_penalty_refunded + $total_interest_refunded;
    }
}
//valor em dívida
if (!function_exists('total_period_in_debt')) {
    function total_period_in_debt($start_date, $end_date)
    {
        $total_period = total_period($start_date, $end_date);
        $total_period_refunded = total_period_refunded($start_date, $end_date);
        return $total_period - $total_period_refunded;
    }
}

//fim de novos metodos

if (!function_exists('plans_by_loan_id')) {
    function plans_by_loan_id($loan_id)
    {
        $plan = Plan::where('loan_id', $loan_id)
            ->where('status', '!=', 1)
            ->orderBy('date', 'asc')
            ->get();
        return $plan;
    }
}

if (!function_exists('money_format2')) {
    function money_format2($money)
    {
        return number_format($money, 2, ',', '.');
    }
}

if (!function_exists('subscription_ended')) {
    function subscription_ended()
    {
        $tenant = Tenant::find(session('tenant_id'));

        $date_now = new DateTime(date("Y-m-d 00:00:00"));
        $end_date = new DateTime($tenant->end_date);

        return ($date_now->format('Y-m-d') > $end_date->format('Y-m-d'));
    }
}

if (!function_exists('tenant_status')) {
    function tenant_status($date)
    {
        $date_now = new DateTime(date("Y-m-d 00:00:00"));
        $end_date = new DateTime($date);
        return ($date_now->format('Y-m-d') < $end_date->format('Y-m-d'));
    }
}

if (!function_exists('send_sms')) {
    function send_sms($name, $contact, $message, $installment_value, $loan_date, $tenant_id, $status)
    {
        $tenant = Tenant::find($tenant_id);

        $nr_sms_message = ceil(mb_strlen($message, 'UTF-8') / 70);

        if ($tenant->nr_sms >= $nr_sms_message) {
            $curl = curl_init();

            $param = array(
                'from' => $tenant->sender_name,
                'username' => "lofne.hello@gmail.com",
                'to' => "+258" . $contact,
                'message' => $message,
                'messageid' => 100023,
                'password' => "6f3f2864a7e50b2cac247c339b8eec9bc83b9ceb"
            );

            curl_setopt_array($curl, array(
                CURLOPT_URL => "https://app.yezosms.com/api",
                CURLOPT_RETURNTRANSFER => true,
                CURLOPT_CUSTOMREQUEST => "POST",
                CURLOPT_POSTFIELDS => $param,
            ));

            $response = curl_exec($curl);
            $array = json_decode($response, true);
            if ($array['status'] === 1) {
                $smsSave = new MessageSent();
                $smsSave->name = $name;
                $smsSave->contact = $contact;
                $smsSave->message = $message;
                $smsSave->data1 = $installment_value;
                $smsSave->data2 = $loan_date;
                $smsSave->status = $status;
                $smsSave->qty = $nr_sms_message;
                $smsSave->tenant_id = $tenant_id;
                $smsSave->save();

                //reduzer sms no tenant
                $tenant->nr_sms = $tenant->nr_sms - $nr_sms_message;
                $tenant->save();
            }
            curl_close($curl);
        }
//        return 1;
    }
}

if (!function_exists('date_to_save')) {
    function date_to_save($date)
    {
        if (!$date || !preg_match('/^\d{2}\/\d{2}\/\d{4}$/', $date)) {
            return null;
        }
        try {
            return Carbon::createFromFormat('d/m/Y', $date)->format('Y-m-d');
        } catch (\Exception $e) {
            return null;
        }
        //return Carbon::createFromFormat('d/m/Y', $date)->format('Y-m-d');
    }
}

if (!function_exists('date_to_show')) {
    function date_to_show($date)
    {
        return Carbon::createFromFormat('Y-m-d', $date)->format('d/m/Y');
    }
}

//pegar a conta usada numa transacao
if (!function_exists('get_account_name')) {
    function get_account_name($from_id, $from)
    {
        $transaction = Transaction::where('from_id', $from_id)
            ->where('from', $from)
            ->with('account')
            ->first();

        if ($transaction) {
            if ($transaction->account) {
                return $transaction->account->name;
            }
        }else{
            return "--";
        }
    }
}

//calculo de entrada e saida


if (!function_exists('transaction_calculation')) {
    function transaction_calculation($account_id)
    {
        $inflow = Transaction::where('account_id', $account_id)
            ->where('type', '1')//entrada
            ->sum('amount');

        $outflow = Transaction::where('account_id', $account_id)
            ->where('type', '0')//saida
            ->sum('amount');

        return ($inflow - $outflow);
    }
}


//loans por nivel de datas

if (!function_exists('loans_pay_today')) {
    function loans_pay_today($user_id)
    {
        $today = now()->format('Y-m-d');

        $items =  Loan::where('status', 1)
            ->when($user_id != 0, function ($query) use($user_id){
                $query->whereHas('borrower', function ($q) use($user_id){
                    $q->where('user_id', $user_id);
                });
            })
            ->whereHas('plans', function ($query) use ($today) {
                $query->whereIn('status', [0, 2])
                    ->whereDate('date', '=', $today); // Filtra pela data mínima em relação à data atual
            })
            ->with(['plans' => function ($query) use ($today) {
                $query->whereIn('status', [0, 2])
                    ->whereDate('date', '=', $today)
                    ->orderBy('date', 'asc'); // Ordena para obter o plano mais próximo da data atual
            }])
            ->paginate(10);

        return $items;
    }
}

if (!function_exists('loans_in_arrears')) {
    function loans_in_arrears($user_id)
    {
        $today = now()->format('Y-m-d');

        $items = Loan::where('status', 1)
            ->when($user_id != 0, function ($query) use($user_id){
                $query->whereHas('borrower', function ($q) use($user_id){
                    $q->where('user_id', $user_id);
                });
            })
            ->whereHas('plans', function ($query) use ($today) {
                $query->whereIn('status', [0, 2])
                    ->whereDate('date', '<', $today); // Filtra `Plans` com data antes de hoje (vencidos)
            })
            ->with(['plans' => function ($query) use ($today) {
                $query->whereIn('status', [0, 2])
                    ->whereDate('date', '<', $today) // Filtra `Plans` com data vencida
                    ->orderBy('date', 'asc'); // Ordena por data ascendente para obter o `Plan` mais próximo que venceu
            }])
            ->paginate(10);

        return $items;
    }
}
if (!function_exists('loans_due')) {
    function loans_due($user_id)
    {
        $today = Carbon::now()->startOfDay();
        $fourDaysAhead = $today->copy()->addDays(4)->format('Y-m-d');
        $fiveDaysAhead = $today->copy()->addDays(5)->format('Y-m-d');
        $threeDaysAhead = $today->copy()->addDays(3)->format('Y-m-d');
        $twoDaysAhead = $today->copy()->addDays(2)->format('Y-m-d');

        $items = Loan::where('status', 1)
            ->whereHas('plans', function ($query) use ($fourDaysAhead, $fiveDaysAhead, $threeDaysAhead, $twoDaysAhead) {
                $query->whereIn('status', [0, 2])
                    ->whereDate('date', $fourDaysAhead)
                    ->orWhereDate('date', $fiveDaysAhead)
                    ->orWhereDate('date', $threeDaysAhead)
                    ->orWhereDate('date', $twoDaysAhead);
            })
            ->when($user_id != 0, function ($query) use($user_id){
                $query->whereHas('borrower', function ($q) use($user_id){
                    $q->where('user_id', $user_id);
                });
            })
            ->with(['plans' => function ($query) use ($fourDaysAhead, $fiveDaysAhead, $threeDaysAhead, $twoDaysAhead) {
                $query->whereIn('status', [0, 2])
                    ->whereDate('date', $fourDaysAhead)
                    ->orWhereDate('date', $fiveDaysAhead)
                    ->orWhereDate('date', $threeDaysAhead)
                    ->orWhereDate('date', $twoDaysAhead)
                    ->orderBy('date', 'asc');
            }])
            ->paginate(10);

        return $items;
    }
}
//fim de loans por nivel de data

if (!function_exists('comp_current_date')) {
    function comp_current_date($date, $status)
    {
        if ($status == 1) {
            $now = Carbon::now()->startOfDay();
            $date = Carbon::parse($date)->startOfDay();
            if ($now <= $date) {
                $diff = $now->diffInDays($date);
                if ($diff <= 5 && $diff >= 1) {
                    return "background-color: #ffc107; color: white"; //5 dias antes
                }
                if ($diff === 0) {
                    return "background-color: #f4796b; color: white"; //no dia
                }
            } else {
                return "background-color: #303030; color: white"; //a data passou
            }
        }else{
            return "";
        }
    }
}

//condicoes para capitalizar um valor
if (!function_exists('capitalize_conditions')) {
    function capitalize_conditions($plan_id)
    {
        $plan = Plan::findOrFail($plan_id);
        return $plan->amount_paid >= ($plan->penalty + $plan->fees);
    }
}
//fim de condicao para capitalizar

//nunca remover
if (!function_exists('checkTenantId')) {
    function checkTenantId()
    {
        return session()->has('tenant_id') && !is_null(session('tenant_id'));
    }
}

