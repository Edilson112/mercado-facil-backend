<?php

//Saber quanto de capital e juros falta
if (!function_exists('new_expected_value')) {
    function new_expected_value()
    {
        $loans = \App\Models\Loan::where('status', 1)
            ->whereHas('borrower', function ($q) {
                $userId = user_id_filter();
                if ($userId != 0) {
                    $q->where('user_id', $userId);
                }
            })
            ->get();
        $expected_value = 0;

        foreach ($loans as $loan) {
            $amortization = 0;
            $fees = 0;
            $penalty = 0;
            $amount_paid = 0;

            $plans = \App\Models\Plan::where('loan_id', $loan->id)
                ->whereIn('status', [0, 2])->get();

            foreach ($plans as $plan) {
                $amortization += $plan->amortization ?? 0;
                $fees += $plan->fees ?? 0;
                $penalty += $plan->penalty ?? 0;
                $amount_paid += $plan->amount_paid ?? 0;
            }

            if ($amount_paid > 0) {
                if ($amount_paid >= $penalty) {
                    $change = $amount_paid - $penalty;
                    $expected_value += max(($amortization + $fees) - $change, 0);
                } else {
                    $expected_value += $amortization + $fees;
                }
            } else {
                $expected_value += $amortization + $fees;
            }
        }
        return $expected_value; // total em falta em todos os loans
    }
}

//Saber quanto de juros de mora falta
if (!function_exists('expected_interest_arrears')) {
    function expected_interest_arrears()
    {
        $loans = \App\Models\Loan::where('status', 1)
            ->whereHas('borrower', function ($q) {
                $userId = user_id_filter();
                if ($userId != 0) {
                    $q->where('user_id', $userId);
                }
            })
            ->get();
        $expected_value = 0;

        foreach ($loans as $loan) {
            $penalty = 0;
            $amount_paid = 0;

            $plans = \App\Models\Plan::where('loan_id', $loan->id)
                ->whereIn('status', [0, 2])
                ->get();

            foreach ($plans as $plan) {
                $penalty += $plan->penalty ?? 0;
                $amount_paid += $plan->amount_paid ?? 0;
            }

            if ($amount_paid < $penalty) {
                $expected_value += ($penalty - $amount_paid);
            }
        }
        return $expected_value;
    }
}


if (!function_exists('user_id_filter')) {
    function user_id_filter()
    {
        $user = auth()->user();

        if ($user && in_array($user->type, ["owner", "supermanager"])) {
            return 0;
        }

        return $user?->id;
    }
}

