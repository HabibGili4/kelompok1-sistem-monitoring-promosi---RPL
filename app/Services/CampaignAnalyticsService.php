<?php

namespace App\Services;

use App\Models\Anggaran;
use App\Models\Campaign;
use Illuminate\Support\Collection;

class CampaignAnalyticsService
{
    public function __construct(
        protected KpiAchievementService $kpiService,
    ) {}

    public function analyzeCampaign(int $campaignId): array
    {
        $campaign = Campaign::with('anggarans')->findOrFail($campaignId);

        $achievements = $this->kpiService->getCampaignAchievements($campaignId);
        $avgKpi = $achievements->avg('achievement_pct') ?: 0;

        $totalDiajukan = $campaign->anggarans()->sum('nominal_diajukan');
        $totalRealisasi = $campaign->anggarans()
            ->whereIn('status_workflow', ['Approve', 'Realisasi', 'Closed'])
            ->sum('nominal_realisasi');

        $budgetUtilization = $totalDiajukan > 0
            ? round(($totalRealisasi / $totalDiajukan) * 100, 2)
            : 0;

        $totalSpend = $totalRealisasi;
        $totalRevenue = $campaign->matrikIklanHarians()->sum('click') * 10000;
        $roas = $totalSpend > 0 ? round($totalRevenue / $totalSpend, 2) : 0;

        $kpiScore = min($avgKpi, 100);
        $budgetScore = match (true) {
            $budgetUtilization <= 100 => 100,
            $budgetUtilization <= 120 => 75,
            $budgetUtilization <= 150 => 50,
            default => 25,
        };
        $roasScore = match (true) {
            $roas >= 2 => 100,
            $roas >= 1 => 75,
            $roas >= 0.5 => 50,
            default => 25,
        };

        $overallScore = round(
            ($kpiScore * 0.4) + ($budgetScore * 0.3) + ($roasScore * 0.3),
            2
        );

        $recommendation = match (true) {
            $overallScore >= 75 => 'Layak Diperluas',
            $overallScore >= 45 => 'Perlu Evaluasi',
            default => 'Wajib Dihentikan',
        };

        return [
            'campaign_id' => $campaign->id,
            'nama_campaign' => $campaign->nama_campaign,
            'jenis_campaign' => $campaign->jenis_campaign,
            'status' => $campaign->status,
            'periode_mulai' => $campaign->periode_mulai?->format('d M Y'),
            'periode_selesai' => $campaign->periode_selesai?->format('d M Y'),
            'avg_kpi_pct' => round($avgKpi, 2),
            'budget_utilization_pct' => $budgetUtilization,
            'total_diajukan' => $totalDiajukan,
            'total_realisasi' => $totalRealisasi,
            'roas' => $roas,
            'overall_score' => $overallScore,
            'recommendation' => $recommendation,
        ];
    }

    public function analyzeAllActive(): Collection
    {
        return Campaign::query()
            ->with(['anggarans', 'kpiParameters', 'matrikIklanHarians'])
            ->where('status', 'Aktif')
            ->get()
            ->map(fn (Campaign $campaign) => $this->analyzeCampaign($campaign->id))
            ->sortByDesc('overall_score')
            ->values();
    }

    public function getRecommendationCounts(): array
    {
        $results = $this->analyzeAllActive();

        return [
            'layak' => $results->where('recommendation', 'Layak Diperluas')->count(),
            'evaluasi' => $results->where('recommendation', 'Perlu Evaluasi')->count(),
            'dihentikan' => $results->where('recommendation', 'Wajib Dihentikan')->count(),
            'total' => $results->count(),
        ];
    }

    public function getGlobalSummary(): array
    {
        $totalKampanyeAktif = Campaign::where('status', 'Aktif')->count();

        $totalAlokasiAnggaran = Campaign::where('status', 'Aktif')
            ->sum('alokasi_anggaran_awal');

        $activeCampaigns = Campaign::where('status', 'Aktif')->get();
        $kpiPctValues = $activeCampaigns->map(fn (Campaign $c) => $this->analyzeCampaign($c->id)['avg_kpi_pct']);
        $rataKpiGlobal = $kpiPctValues->isNotEmpty() ? round($kpiPctValues->avg(), 2) : 0;

        $sisaDanaTersedia = Anggaran::whereIn('status_workflow', ['Approve', 'Realisasi', 'Closed'])
            ->sum('sisa_saldo');

        return [
            'total_kampanye_aktif' => $totalKampanyeAktif,
            'total_alokasi_anggaran' => $totalAlokasiAnggaran,
            'rata_kpi_global' => $rataKpiGlobal,
            'sisa_dana_tersedia' => $sisaDanaTersedia,
        ];
    }

    public function getTopPerformer(int $limit = 3): Collection
    {
        return $this->analyzeAllActive()
            ->sortByDesc('overall_score')
            ->take($limit)
            ->values();
    }

    public function getHighestBurnRate(int $limit = 3): Collection
    {
        return $this->analyzeAllActive()
            ->sortByDesc('budget_utilization_pct')
            ->take($limit)
            ->values();
    }

    public function getKpiChartData(): array
    {
        $campaigns = Campaign::where('status', 'Aktif')->get();

        $labels = [];
        $targets = [];
        $actuals = [];

        foreach ($campaigns as $campaign) {
            $labels[] = $campaign->nama_campaign;

            $avgTarget = $campaign->kpiParameters()->avg('target_kuantitatif') ?: 0;
            $targets[] = round($avgTarget, 2);

            $achievements = $this->kpiService->getCampaignAchievements($campaign->id);
            $avgActual = $achievements->avg('actual') ?: 0;
            $actuals[] = round($avgActual, 2);
        }

        return [
            'labels' => $labels,
            'targets' => $targets,
            'actuals' => $actuals,
        ];
    }

    public function getBudgetChartData(): array
    {
        $totalRealisasi = Anggaran::whereIn('status_workflow', ['Approve', 'Realisasi', 'Closed'])
            ->sum('nominal_realisasi');

        $totalSisa = Anggaran::whereIn('status_workflow', ['Approve', 'Realisasi', 'Closed'])
            ->sum('sisa_saldo');

        return [
            'terpakai' => $totalRealisasi,
            'sisa' => $totalSisa,
        ];
    }

    public function formatRupiah(float $value): string
    {
        return 'Rp '.number_format($value, 0, ',', '.');
    }
}
