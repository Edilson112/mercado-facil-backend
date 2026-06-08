<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Transaction;
use App\Models\Vendor;
use App\Models\Account;
use App\Models\OriginChannel;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class DashboardController extends Controller
{
    /**
     * Estatísticas do dashboard
     */
    public function stats()
    {
        try {
            // 1. Arrecadado na semana
            $weekStart = now()->startOfWeek();
            $weekEnd = now()->endOfWeek();
            $weeklyAmount = Transaction::whereBetween('created_at', [$weekStart, $weekEnd])->sum('amount');
            
            // Arrecadado semana passada (para trend)
            $lastWeekStart = now()->subWeek()->startOfWeek();
            $lastWeekEnd = now()->subWeek()->endOfWeek();
            $lastWeekAmount = Transaction::whereBetween('created_at', [$lastWeekStart, $lastWeekEnd])->sum('amount');
            
            $weeklyTrend = 0;
            if ($lastWeekAmount > 0) {
                $weeklyTrend = round((($weeklyAmount - $lastWeekAmount) / $lastWeekAmount) * 100, 1);
            }
            
            // 2. VENDEDORES ATIVOS = Vendedores que têm conta registrada (accounts)
            $activeVendors = Account::distinct('vendor_id')->count('vendor_id');
            
            // Trend de vendedores ativos (comparação com período anterior)
            $oldActiveVendors = Account::where('created_at', '<', now()->subDays(30))
                ->distinct('vendor_id')
                ->count('vendor_id');
            
            $vendorTrend = $oldActiveVendors > 0 ? ($activeVendors - $oldActiveVendors) : $activeVendors;
            
            // 3. Vendedores em atraso (com balance > 0)
            $overdueCount = Account::where('balance', '>', 0)->count();
            
            // Trend de atraso
            $oldOverdueCount = Account::where('balance', '>', 0)
                ->where('updated_at', '<', now()->subDays(7))
                ->count();
            
            $overdueTrend = $oldOverdueCount > 0 ? ($overdueCount - $oldOverdueCount) : $overdueCount;
            
            // 4. Taxa de adimplência
            $totalVendors = Vendor::count();
            $totalWithAccount = Account::distinct('vendor_id')->count('vendor_id');
            $complianceRate = $totalWithAccount > 0 ? round((($totalWithAccount - $overdueCount) / $totalWithAccount) * 100) : 100;
            
            // Trend da adimplência
            $oldComplianceRate = $totalWithAccount > 0 ? round((($totalWithAccount - $oldOverdueCount) / $totalWithAccount) * 100) : 100;
            $complianceTrend = $complianceRate - $oldComplianceRate;
            
            // 5. Distribuição por canal
            $totalAmount = Transaction::sum('amount');
            $channelDistribution = OriginChannel::withCount(['transactions as total' => function($q) {
                $q->select(DB::raw('COALESCE(SUM(amount), 0)'));
            }])->get()->map(function($channel) use ($totalAmount) {
                $percent = $totalAmount > 0 ? round(($channel->total / $totalAmount) * 100) : 0;
                return [
                    'name' => $channel->name,
                    'percent' => $percent
                ];
            });
            
            return response()->json([
                'weekly_amount' => $weeklyAmount,
                'weekly_trend' => $weeklyTrend,
                'active_vendors' => $activeVendors,
                'vendor_trend' => $vendorTrend,
                'compliance_rate' => $complianceRate,
                'compliance_trend' => $complianceTrend,
                'overdue_count' => $overdueCount,
                'overdue_trend' => $overdueTrend,
                'channel_distribution' => $channelDistribution
            ]);
            
        } catch (\Exception $e) {
            Log::error('Erro no dashboard stats: ' . $e->getMessage());
            return response()->json([
                'weekly_amount' => 0,
                'weekly_trend' => 0,
                'active_vendors' => 0,
                'vendor_trend' => 0,
                'compliance_rate' => 0,
                'compliance_trend' => 0,
                'overdue_count' => 0,
                'overdue_trend' => 0,
                'channel_distribution' => [
                    ['name' => 'SMS', 'percent' => 0],
                    ['name' => 'USSD', 'percent' => 0],
                    ['name' => 'Dinheiro', 'percent' => 0]
                ]
            ]);
        }
    }
    
    /**
     * Lista de vendedores em atraso (com balance > 0)
     */
    public function overdueVendors()
    {
        try {
            $vendors = Vendor::with('account')
                ->whereHas('account', function($q) {
                    $q->where('balance', '>', 0);
                })
                ->get()
                ->map(function($vendor) {
                    // Calcular dias em atraso
                    $lastTransaction = $vendor->transactions()->latest()->first();
                    $overdueDays = 0;
                    
                    if ($lastTransaction && $lastTransaction->payment_date) {
                        $overdueDays = now()->diffInDays($lastTransaction->payment_date);
                    } elseif ($lastTransaction && $lastTransaction->created_at) {
                        $overdueDays = now()->diffInDays($lastTransaction->created_at);
                    } elseif ($vendor->created_at) {
                        $overdueDays = now()->diffInDays($vendor->created_at);
                    }
                    
                    // Se não tiver transação, usar data de criação da conta
                    if ($overdueDays == 0 && $vendor->account) {
                        $overdueDays = now()->diffInDays($vendor->account->created_at);
                    }
                    
                    return [
                        'id' => $vendor->id,
                        'nui' => $vendor->nui,
                        'full_name' => $vendor->full_name,
                        'phone_number' => $vendor->phone_number,
                        'location' => $vendor->location ?? 'Sem localização',
                        'overdue_days' => $overdueDays,
                        'account' => $vendor->account
                    ];
                });
            
            return response()->json([
                'data' => $vendors
            ]);
            
        } catch (\Exception $e) {
            Log::error('Erro ao carregar vendedores em atraso: ' . $e->getMessage());
            return response()->json(['data' => []]);
        }
    }
    
    /**
     * Histórico de boletins enviados
     */
    public function reportHistory()
    {
        try {
            $reports = DB::table('logs')
                ->where('module', 'report')
                ->where('operation', 'weekly_report')
                ->orderBy('created_at', 'desc')
                ->take(10)
                ->get()
                ->map(function($log) {
                    $date = \Carbon\Carbon::parse($log->created_at);
                    $weekNumber = $date->weekOfYear;
                    $startDate = $date->copy()->startOfWeek()->format('d/m');
                    $endDate = $date->copy()->endOfWeek()->format('d/m');
                    
                    return [
                        'id' => $log->id,
                        'week' => "Sem {$weekNumber} · {$startDate}–{$endDate}",
                        'detail' => "Enviado " . $date->format('D, d M · H:i') . " · destinatários",
                        'pdf_url' => url("/api/reports/download/{$log->id}")
                    ];
                });
            
            return response()->json(['data' => $reports]);
            
        } catch (\Exception $e) {
            Log::error('Erro ao carregar histórico: ' . $e->getMessage());
            return response()->json(['data' => []]);
        }
    }
    
    /**
     * Salvar configuração do boletim
     */
    public function saveReportConfig(Request $request)
    {
        try {
            $validated = $request->validate([
                'recipients' => 'required|string',
                'frequency' => 'required|string',
                'time' => 'required|string'
            ]);
            
            cache(['report_config' => $validated], now()->addDays(30));
            
            return response()->json([
                'message' => 'Configuração salva com sucesso!'
            ]);
            
        } catch (\Exception $e) {
            return response()->json([
                'message' => 'Erro ao salvar configuração'
            ], 500);
        }
    }
    
    /**
     * Download do PDF do boletim
     */
    public function downloadReport($id)
    {
        try {
            $log = DB::table('logs')->where('id', $id)->first();
            
            if (!$log) {
                return response()->json(['message' => 'Relatório não encontrado'], 404);
            }
            
            // Aqui você implementa a geração do PDF
            return response()->json(['message' => 'PDF em desenvolvimento']);
            
        } catch (\Exception $e) {
            return response()->json(['message' => 'Erro ao gerar PDF'], 500);
        }
    }
}