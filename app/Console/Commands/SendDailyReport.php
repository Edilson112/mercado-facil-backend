<?php

namespace App\Console\Commands;

use App\Mail\DailyReport;
use App\Models\Plan;
use App\Models\Tenant;
use Carbon\Carbon;
use Illuminate\Console\Command;
use PDF;
use Illuminate\Support\Facades\Mail;

class SendDailyReport extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'app:send-daily-report';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Command description';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $today = Carbon::today()->toDateString();

        $data = [
            'tenant' => Tenant::findOrFail(1),
            'start_date' => $today,
            'end_date' => $today,
            'date' => date('m/d/Y'),
            'items' => Plan::whereDate('date', '<=', $today)->whereIn('status', [0, 2])
                ->whereHas('loan', function ($query) {
                    $query->where('status', 1);
                })
                ->with('loan', 'loan.borrower', 'payments')
                ->orderBy('date', 'asc')
                ->get()
        ];
        // gerar PDF
        $pdf = PDF::loadView('upcoming-payments-pdf', $data);
        $pdf->setPaper('A4');

        // enviar e-mail
        Mail::to('gildojalane@email.com')->send(new DailyReport($data, $pdf->output()));

        $this->info('Relatório enviado com sucesso.');
    }
}
