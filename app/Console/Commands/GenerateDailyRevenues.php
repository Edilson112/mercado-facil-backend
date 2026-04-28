<?php

namespace App\Console\Commands;

use App\Models\Allocation;
use App\Models\Revenues;
use App\Models\Tenant;
use App\Models\Log;
use Carbon\Carbon;
use Illuminate\Console\Command;


class GenerateDailyRevenues extends Command
{
    protected $signature = 'app:generate-daily-revenues';
    protected $description = 'Gera receitas diárias pendentes para todas as alocações activas';

    /**
     * The name and signature of the console command.
     *
     * @var string
     */
   
    /**
     * The console command description.
     *
     * @var string
     */
    

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $today = Carbon::today();
        $generated = 0;
        $skipped = 0;

        // Percorre todos os tenants
        $tenants = Tenant::all();

        foreach ($tenants as $tenant) {

        // Busca todas as alocações activas deste tenant
            $allocations = Allocation::where('tenant_id', $tenant->id)
                ->where('status', 'Active')
                ->whereDate('start_date', '<=', $today)
                ->where(function ($q) use ($today) {
                    $q->whereNull('end_date')
                      ->orWhereDate('end_date', '>=', $today);
                })
                ->with('allocationType') // carrega a rota
                ->get();

            foreach ($allocations as $allocation) {

                // Ignora se a rota não estiver activa ou não tiver base_fare
                if (!$allocation->allocationType) continue;
                if (!$allocation->allocationType->is_active) continue;
                if (!$allocation->allocationType->base_fare) continue;

                // Verifica se já existe receita gerada hoje para esta alocação
                $alreadyExists = Revenues::where('allocation_id', $allocation->id)
                    ->whereDate('revenue_date', $today)
                    ->where('is_auto_generated', true)
                    ->exists();

            if ($alreadyExists) {
                    $skipped++;
                    continue;
                }

               // Cria a receita pendente
                Revenues::generateForAllocation($allocation);
                $generated++;
            }
        }
        // Regista no log
        Log::create([
            'operation'   => 'GenerateDailyRevenues',
            'description' => "Receitas geradas: {$generated} | Ignoradas (já existiam): {$skipped} | Data: {$today->toDateString()}",
            'module'      => 'Revenues',
        ]);

        $this->info("✅ Receitas geradas: {$generated} | Ignoradas: {$skipped}");

    }
}
