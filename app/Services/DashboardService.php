<?php

namespace App\Services;

use App\Models\Anggaran;
use App\Models\AuditLog;
use App\Models\Campaign;
use Carbon\Carbon;
use Illuminate\Support\Facades\Cache;

class DashboardService
{
    public function __construct(
        protected CampaignAnalyticsService $analytics,
        protected KpiAchievementService $kpiService,
    ) {}

    public function getSummaryMetrics(): array
    {
        return Cache::remember('dashboard_summary_metrics_v2', 300, function () {
            $activeCampaigns = Campaign::with(['anggarans', 'kpiParameters', 'matrikIklanHarians'])
                ->where('status', 'Aktif')
                ->get();
            $totalCampaignAktif = $activeCampaigns->count();

            $totalAlokasi = $activeCampaigns->sum('alokasi_anggaran_awal');

            $kpiValues = $activeCampaigns->map(
                fn (Campaign $c) => $this->analytics->analyzeCampaign($c->id)['avg_kpi_pct']
            );
            $globalKpi = $kpiValues->isNotEmpty() ? round($kpiValues->avg(), 2) : 0;

            $sisaSaldo = Anggaran::whereIn('status_workflow', ['Approve', 'Realisasi', 'Closed'])
                ->sum('sisa_saldo');

            return [
                'total_campaign_aktif' => $totalCampaignAktif,
                'total_alokasi_anggaran' => (float) $totalAlokasi,
                'global_kpi_achievement' => $globalKpi,
                'sisa_saldo_divisi' => (float) $sisaSaldo,
            ];
        });
    }

    public function getMonthlyTrendData(): array
    {
        return Cache::remember('dashboard_monthly_trend_v2', 300, function () {
            $campaigns = Campaign::with(['kpiParameters', 'matrikIklanHarians'])
                ->where('status', 'Aktif')
                ->orderBy('periode_mulai')
                ->get();

            $monthly = [];

            foreach ($campaigns as $campaign) {
                $month = $campaign->periode_mulai?->format('Y-m');
                if (! $month) {
                    continue;
                }

                if (! isset($monthly[$month])) {
                    $monthly[$month] = ['total' => 0, 'count' => 0];
                }

                $achievements = $this->kpiService->getCampaignAchievements($campaign->id);
                $avg = $achievements->avg('achievement_pct') ?: 0;
                $monthly[$month]['total'] += $avg;
                $monthly[$month]['count']++;
            }

            ksort($monthly);

            $labels = [];
            $targets = [];
            $actuals = [];

            foreach ($monthly as $month => $data) {
                $labels[] = Carbon::createFromFormat('Y-m', $month)->isoFormat('MMM Y');
                $targets[] = 100;
                $actuals[] = round($data['total'] / max($data['count'], 1), 2);
            }

            return compact('labels', 'targets', 'actuals');
        });
    }

    public function getBudgetStatusData(): array
    {
        return Cache::remember('dashboard_budget_status_v2', 300, function () {
            $terpakai = Anggaran::whereIn('status_workflow', ['Approve', 'Realisasi', 'Closed'])
                ->sum('nominal_realisasi');

            $sisa = Anggaran::whereIn('status_workflow', ['Approve', 'Realisasi', 'Closed'])
                ->sum('sisa_saldo');

            return [
                'labels' => ['Terpakai', 'Sisa'],
                'data' => [round((float) $terpakai, 2), round((float) $sisa, 2)],
                'colors' => ['#ef4444', '#3b82f6'],
            ];
        });
    }

    public function getTopPerformer(int $limit = 3): array
    {
        return Cache::remember('dashboard_top_performer_v2', 300, function () use ($limit) {
            return $this->analytics->analyzeAllActive()
                ->sortByDesc('overall_score')
                ->take($limit)
                ->values()
                ->toArray();
        });
    }

    public function getHighestBurnRate(int $limit = 3): array
    {
        return Cache::remember('dashboard_highest_burn_rate_v2', 300, function () use ($limit) {
            return $this->analytics->analyzeAllActive()
                ->sortByDesc('budget_utilization_pct')
                ->take($limit)
                ->values()
                ->toArray();
        });
    }

    public function getRecommendationLabels(): array
    {
        return Cache::remember('dashboard_recommendations_v2', 300, function () {
            return $this->analytics->analyzeAllActive()->map(function (array $item): array {
                $kpi = $item['avg_kpi_pct'];
                $budget = $item['budget_utilization_pct'];

                if ($kpi > 90 && $budget < 80) {
                    $item['auto_label'] = 'Layak Diperluas';
                    $item['label_type'] = 'success';
                } elseif ($budget > 90 && $kpi < 50) {
                    $item['auto_label'] = 'Wajib Dihentikan';
                    $item['label_type'] = 'danger';
                } else {
                    $item['auto_label'] = 'Perlu Evaluasi';
                    $item['label_type'] = 'warning';
                }

                return $item;
            })->values()->toArray();
        });
    }

    public function getRecentActivities(int $limit = 5): array
    {
        return Cache::remember('dashboard_recent_activities_v2', 120, function () use ($limit) {
            return AuditLog::with('user')
                ->orderBy('timestamp', 'desc')
                ->take($limit)
                ->get()
                ->map(fn (AuditLog $log) => [
                    'user_name' => $log->user?->nama_lengkap ?? 'System',
                    'jenis_aktivitas' => $log->jenis_aktivitas,
                    'nama_modul' => $log->nama_modul,
                    'waktu' => $log->timestamp->format('d M Y H:i'),
                ])
                ->values()
                ->toArray();
        });
    }

    public function getSystemAlerts(): array
    {
        return Cache::remember('dashboard_system_alerts_v2', 300, function () {
            $now = now();

            $deadlineAlerts = Campaign::where('status', 'Aktif')
                ->whereBetween('periode_selesai', [$now, $now->copy()->addDays(7)])
                ->get()
                ->map(fn (Campaign $c) => [
                    'type' => 'deadline',
                    'campaign' => $c->nama_campaign,
                    'message' => 'Deadline KPI: H-'.$now->diffInDays($c->periode_selesai, false)
                        .' ('.$c->periode_selesai->format('d M Y').')',
                    'urgency' => $now->diffInDays($c->periode_selesai, false) <= 3 ? 'high' : 'medium',
                ]);

            $campaignsWithAnggaran = Campaign::with(['anggarans' => function ($q) {
                $q->select('campaign_id', 'nominal_diajukan', 'nominal_realisasi', 'status_workflow');
            }])
                ->where('status', 'Aktif')
                ->get();

            $budgetAlerts = $campaignsWithAnggaran->filter(
                fn (Campaign $c) => $c->anggarans->sum('nominal_diajukan') > 0
                    && ($c->anggarans->whereIn('status_workflow', ['Approve', 'Realisasi', 'Closed'])->sum('nominal_realisasi')
                        / $c->anggarans->sum('nominal_diajukan')) > 0.8
            )->map(function (Campaign $c) {
                $totalDiajukan = $c->anggarans->sum('nominal_diajukan');
                $totalRealisasi = $c->anggarans
                    ->whereIn('status_workflow', ['Approve', 'Realisasi', 'Closed'])
                    ->sum('nominal_realisasi');
                $util = round(($totalRealisasi / $totalDiajukan) * 100, 1);

                return [
                    'type' => 'budget',
                    'campaign' => $c->nama_campaign,
                    'message' => "Budget terserap {$util}% dari alokasi",
                    'urgency' => $util > 90 ? 'high' : 'medium',
                ];
            });

            return array_merge($deadlineAlerts->toArray(), $budgetAlerts->toArray());
        });
    }

    public function formatRupiah(float $value): string
    {
        return 'Rp '.number_format($value, 0, ',', '.');
    }
}
