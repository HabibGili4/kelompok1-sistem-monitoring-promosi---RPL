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
     * berdasarkan data Matrik Iklan Harian yang terakumulasi
     */
    public function calculateActualForCampaign(int $campaignId, string $indikator): float
    {
        $matriks = MatrikIklanHarian::where('campaign_id', $campaignId)->get();

        if ($matriks->isEmpty()) {
            return 0.0;
        }

        return match (strtoupper($indikator)) {
            'REACH' => (float) $matriks->sum('reach'),
            'IMPRESSION' => (float) $matriks->sum('impression'),
            'CLICK' => (float) $matriks->sum('click'),
            'CTR' => $this->calculateCTR($matriks),
            'CPC' => $this->calculateCPC($matriks),
            'CPL' => $this->calculateCPL($matriks),
            'ROAS' => $this->calculateROAS($matriks, $campaignId),
            default => (float) $matriks->sum('click'),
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
     */
    public function getCampaignAchievements(int $campaignId): Collection
    {
        return KpiParameter::where('campaign_id', $campaignId)
            ->get()
            ->map(function (KpiParameter $kpi) {
                $actual = $this->calculateActualForCampaign($kpi->campaign_id, $kpi->nama_indikator);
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

    private function calculateCTR(Collection $matriks): float
    {
        $totalClick = $matriks->sum('click');
        $totalImpression = $matriks->sum('impression');

        if ($totalImpression === 0) {
            return 0.0;
        }

        return round(($totalClick / $totalImpression) * 100, 2);
    }

    private function calculateCPC(Collection $matriks): float
    {
        // CPC butuh data biaya — return click count sebagai proxy
        return (float) $matriks->sum('click');
    }

    private function calculateCPL(Collection $matriks): float
    {
        // CPL butuh data leads — return click count sebagai proxy
        return (float) $matriks->sum('click');
    }

    private function calculateROAS(Collection $matriks, int $campaignId): float
    {
        // ROAS = Revenue / Spend — butuh integrasi anggaran
        $campaign = Campaign::find($campaignId);
        $totalSpend = $campaign?->anggarans()
            ->whereIn('status_workflow', ['Approve', 'Realisasi', 'Closed'])
            ->sum('nominal_realisasi') ?? 0;

        $totalRevenue = $matriks->sum('click') * 10000; // proxy revenue

        if ($totalSpend === 0) {
            return 0.0;
        }

        return round($totalRevenue / $totalSpend, 2);
    }
}
