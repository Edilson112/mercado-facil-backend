<?php

namespace App\Livewire;

use App\Models\Member;
use App\Models\Rotation;
use Livewire\Component;
use Illuminate\Support\Facades\Hash;
use Livewire\Attributes\Rule;
use App\Models\User;
use Livewire\WithPagination;
use Livewire\Attributes\Url;

class DashboardSecondaryLivewire extends Component
{
    public $user_id_filter = '';

    public function mount()
    {

        if (auth()->user()->type === "owner") {
            $this->user_id_filter = 0;
        } else {
            $this->user_id_filter = auth()->user()->id;
        }

    }

    public function render()
    {
        $total_members = Member::when($this->user_id_filter != 0, function ($query) {
            $query->where('user_id', $this->user_id_filter);
        })->count();

        $active_rotations = Rotation::where('status', 1)
            ->whereHas('member', function ($query) {
                $query->when($this->user_id_filter != 0, function ($subQuery) {
                    $subQuery->where('user_id', $this->user_id_filter);
                });
            })->count();

        $rotations_completed = Rotation::where('status', 2)
            ->whereHas('member', function ($query) {
                $query->when($this->user_id_filter != 0, function ($subQuery) {
                    $subQuery->where('user_id', $this->user_id_filter);
                });
            })->count();

        $total_earnings = Rotation::where('status', 2)
            ->whereHas('member', function ($query) {
                $query->when($this->user_id_filter != 0, function ($subQuery) {
                    $subQuery->where('user_id', $this->user_id_filter);
                });
            })->sum('first_deposit');

        $expected_earnings = Rotation::where('status', 1)
            ->whereHas('member', function ($query) {
                $query->when($this->user_id_filter != 0, function ($subQuery) {
                    $subQuery->where('user_id', $this->user_id_filter);
                });
            })->sum('first_deposit');

        return view('livewire.dashboard-secondary-livewire',
            [
                'total_members' => $total_members,
                'active_rotations' => $active_rotations,
                'rotations_completed' => $rotations_completed,

                'total_earnings' => $total_earnings,
                'expected_earnings' => $expected_earnings,
            ]
        )->extends('main')->section('content');
    }
}
