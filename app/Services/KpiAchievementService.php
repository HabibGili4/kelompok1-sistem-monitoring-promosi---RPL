<?php

namespace App\Services;

use App\Models\Campaign;
use App\Models\KpiParameter;
use App\Models\MatrikIklanHarian;
use Illuminate\Support\Collection;

class KpiAchievementService
{
    /**
     * Hitung nilai aktual KPI untuk satu campaign
     * menggunakan SQL aggregate untuk performa optimal
     */
    public function calculateActualForCampaign(int $campaignId, string $indikator): float
    {
        return match (strtoupper($indikator)) {
            'REACH' => (float) MatrikIklanHarian::where('campaign_id', $campaignId)->sum('reach'),
            'IMPRESSION' => (float) MatrikIklanHarian::where('campaign_id', $campaignId)->sum('impression'),
            'CLICK' => (float) MatrikIklanHarian::where('campaign_id', $campaignId)->sum('click'),
            'CTR' => $this->calculateCTRFromSql($campaignId),
            'CPC' => $this->calculateCPCFromSql($campaignId),
            'CPL' => $this->calculateCPLFromSql($campaignId),
            'ROAS' => $this->calculateROASFromSql($campaignId),
            default => (float) MatrikIklanHarian::where('campaign_id', $campaignId)->sum('click'),
        };
    }

    /**
     * Hitung achievement % per KPI parameter
     */
    public function calculateAchievementPercentage(KpiParameter $kpi): float
    {
        $actual = $this->calculateActualForCampaign($kpi->campaign_id, $kpi->nama_indikator);

        if ($kpi->target_kuantitatif <= 0) {
            return 0.0;
        }

        return round(($actual / (float) $kpi->target_kuantitatif) * 100, 2);
    }

    /**
     * Ambil semua achievement untuk satu campaign
     * Menggunakan single query untuk mengambil semua KPI sekaligus
     */
    public function getCampaignAchievements(int $campaignId): Collection
    {
        $aggregate = MatrikIklanHarian::where('campaign_id', $campaignId)
            ->selectRaw('
                COALESCE(SUM(reach), 0) as total_reach,
                COALESCE(SUM(impression), 0) as total_impression,
                COALESCE(SUM(click), 0) as total_click
            ')
            ->first();

        $campaign = Campaign::find($campaignId);
        $totalSpend = $campaign?->anggarans()
            ->whereIn('status_workflow', ['Approve', 'Realisasi', 'Closed'])
            ->sum('nominal_realisasi') ?? 0;

        return KpiParameter::where('campaign_id', $campaignId)
            ->get()
            ->map(function (KpiParameter $kpi) use ($aggregate, $totalSpend) {
                $actual = $this->computeActualFromAggregate($kpi->nama_indikator, $aggregate, $totalSpend);
                $achievement = $kpi->target_kuantitatif > 0
                    ? round(($actual / (float) $kpi->target_kuantitatif) * 100, 2)
                    : 0;

                return [
                    'kpi_id' => $kpi->id,
                    'indikator' => $kpi->nama_indikator,
                    'target' => (float) $kpi->target_kuantitatif,
                    'actual' => $actual,
                    'achievement_pct' => $achievement,
                    'status' => $achievement >= 100 ? 'Terpenuhi' : ($achievement >= 80 ? 'Mendekati' : 'Kurang'),
                ];
            });
    }

    private function calculateCTRFromSql(int $campaignId): float
    {
        $aggregate = MatrikIklanHarian::where('campaign_id', $campaignId)
            ->selectRaw('COALESCE(SUM(click), 0) as total_click, COALESCE(SUM(impression), 0) as total_impression')
            ->first();

        if ($aggregate->total_impression === 0) {
            return 0.0;
        }

        return round(($aggregate->total_click / $aggregate->total_impression) * 100, 2);
    }

    private function calculateCPCFromSql(int $campaignId): float
    {
        return (float) MatrikIklanHarian::where('campaign_id', $campaignId)->sum('click');
    }

    private function calculateCPLFromSql(int $campaignId): float
    {
        return (float) MatrikIklanHarian::where('campaign_id', $campaignId)->sum('click');
    }

    private function calculateROASFromSql(int $campaignId): float
    {
        $campaign = Campaign::find($campaignId);
        $totalSpend = $campaign?->anggarans()
            ->whereIn('status_workflow', ['Approve', 'Realisasi', 'Closed'])
            ->sum('nominal_realisasi') ?? 0;

        $totalClick = MatrikIklanHarian::where('campaign_id', $campaignId)->sum('click');
        $totalRevenue = $totalClick * 10000;

        if ($totalSpend === 0) {
            return 0.0;
        }

        return round($totalRevenue / $totalSpend, 2);
    }

    private function computeActualFromAggregate(string $indikator, object $aggregate, float $totalSpend): float
    {
        return match (strtoupper($indikator)) {
            'REACH' => (float) $aggregate->total_reach,
            'IMPRESSION' => (float) $aggregate->total_impression,
            'CLICK' => (float) $aggregate->total_click,
            'CTR' => $aggregate->total_impression > 0
                ? round(($aggregate->total_click / $aggregate->total_impression) * 100, 2)
                : 0.0,
            'CPC' => (float) $aggregate->total_click,
            'CPL' => (float) $aggregate->total_click,
            'ROAS' => $totalSpend > 0
                ? round(($aggregate->total_click * 10000) / $totalSpend, 2)
                : 0.0,
            default => (float) $aggregate->total_click,
        };
    }
}
