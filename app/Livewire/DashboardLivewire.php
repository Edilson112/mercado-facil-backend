<?php

namespace App\Livewire;

use App\Models\Borrower;
use App\Models\Loan;
use App\Models\Payment;
use App\Models\Plan;
use App\Models\Tenant;
use App\Rules\ValidDate;
use Livewire\Component;
use Illuminate\Support\Facades\Hash;
use Livewire\Attributes\Rule;
use App\Models\User;
use Livewire\WithPagination;
use Livewire\Attributes\Url;

class DashboardLivewire extends Component
{
    public $plan_penalty = 0, $payments_penalty = 0, $net_penalty = 0,
        $plan_amortization = 0, $payments_amortization = 0, $net_amortization = 0,
        $plan_fees = 0, $payments_fees = 0, $net_fees = 0,
        $plan_total = 0, $payments_total = 0, $net_total = 0, $user_id_filter = '';


    #[Rule([
        'date_start' => [
            'required',
            'min:10',
            'max:10',
            new ValidDate,
        ],
    ],
        as: 'data de início'
    )]
    public $date_start = '';

    #[Rule([
        'date_end' => [
            'required',
            'min:10',
            'max:10',
            new ValidDate,
        ],
    ],
        as: 'data de fim'
    )]
    public $date_end = '';

    public function mount(){
        $this->dispatch('reloadComponent');

        $this->date         = now()->format('d/m/Y');
        $this->date_start = $this->date;
        $this->date_end = $this->date;

        if (auth()->user()->type === "owner" || auth()->user()->type === "supermanager") {
            $this->user_id_filter = 0;
        } else {
            $this->user_id_filter = auth()->user()->id;
        }
    }

    public function render()
    {
        $this->expectedValue();

        $user_id_filter = $this->user_id_filter;

        return view('livewire.dashboard-livewire',
           [
                'nr_borrower' =>
                    Borrower::when($user_id_filter != 0, function ($query) use ($user_id_filter) {
                        return $query->where('user_id', $user_id_filter);
                    })->count(),
                'active_loans' => Loan::where('status', 1)
                    ->when($user_id_filter != 0, function ($query) use ($user_id_filter) {
                        return $query->whereHas('borrower', function ($q) use ($user_id_filter) {
                            $q->where('user_id', $user_id_filter);
                        });
                    })
                    ->count(),
                'total_loans' => Loan::whereIn('status', [1, 2])->whereNull('parent_loan_id')
                    ->when($user_id_filter != 0, function ($query) use ($user_id_filter) {
                        return $query->whereHas('borrower', function ($q) use ($user_id_filter) {
                            $q->where('user_id', $user_id_filter);
                        });
                    })
                    ->count(),
                'date' => now()->format('d/m/Y H:i:s'),
                'start_date' => Loan::when($user_id_filter != 0, function ($query) use ($user_id_filter) {
                        return $query->whereHas('borrower', function ($q) use ($user_id_filter) {
                            $q->where('user_id', $user_id_filter);
                        });
                    })
                ->min('loan_date'),
                'end_date' => now()->format('Y-m-d'),

                'outstanding_loans' => Loan::where('status', 0)
                    ->when($user_id_filter != 0, function ($query) use ($user_id_filter) {
                        return $query->whereHas('borrower', function ($q) use ($user_id_filter) {
                            $q->where('user_id', $user_id_filter);
                        });
                    })
                    ->count(),
                'rejected_loans' => Loan::where('status', 3)
                    ->when($user_id_filter != 0, function ($query) use ($user_id_filter) {
                        return $query->whereHas('borrower', function ($q) use ($user_id_filter) {
                            $q->where('user_id', $user_id_filter);
                        });
                    })
                    ->count(),
                'tenant' => Tenant::find(session('tenant_id')),

                //valores esperados hoje
               'plan_penalty' => $this->plan_penalty,
               'payments_penalty' => $this->payments_penalty,
               'net_penalty' => $this->net_penalty,
               'plan_amortization' => $this->plan_amortization,
               'payments_amortization' => $this->payments_amortization,
               'net_amortization' => $this->net_amortization,
               'plan_fees' => $this->plan_fees,
               'payments_fees' => $this->payments_fees,
               'net_fees' => $this->net_fees,
               'plan_total' => $this->plan_total,
               'payments_total' => $this->payments_total,
               'net_total' => $this->net_total,
           ]
        )->extends('main')->section('content');
    }

    public function expectedValue(){
        $user_id_filter = $this->user_id_filter;

        $this->plan_penalty = 0;
        $this->payments_penalty = 0;
        $this->net_penalty = 0;
        $this->plan_amortization = 0;
        $this->payments_amortization = 0;
        $this->net_amortization = 0;
        $this->plan_fees = 0;
        $this->payments_fees = 0;
        $this->net_fees = 0;
        $this->plan_total = 0;
        $this->payments_total = 0;
        $this->net_total = 0;

        $plans = Plan::whereBetween('date', [date_to_save($this->date_start), date_to_save($this->date_end)])
            ->whereIn('status', [0, 2])
            ->whereHas('loan', function ($query) use ($user_id_filter) {
                $query->where('status', 1)
                    ->when($user_id_filter != 0, function ($q) use ($user_id_filter) {
                        $q->whereHas('borrower', function ($sub) use ($user_id_filter) {
                            $sub->where('user_id', $user_id_filter);
                        });
                    });
            })
            ->with('loan', 'payments')->get();

        foreach ($plans as $plan) {
            $this->plan_penalty += $plan->penalty;
            $this->payments_penalty += $plan->payments->sum('penalty');

            $this->plan_amortization += $plan->amortization;
            $this->payments_amortization += $plan->payments->sum('amortization');

            $this->plan_fees += $plan->fees;
            $this->payments_fees += $plan->payments->sum('fees');
        }
        $this->net_penalty = $this->plan_penalty - $this->payments_penalty;
        $this->net_fees = $this->plan_fees - $this->payments_fees;
        $this->net_amortization = $this->plan_amortization - $this->payments_amortization;

        $this->plan_total = $this->plan_penalty + $this->plan_amortization + $this->plan_fees;
        $this->payments_total = $this->payments_penalty + $this->payments_amortization + $this->payments_fees;
        $this->net_total = $this->plan_total - $this->payments_total;
    }
}
