<?php

namespace App\Services;

use App\Models\Anggaran;
use App\Models\AuditLog;
use App\Models\Campaign;
use Barryvdh\DomPDF\Facade\Pdf;

class ReportingService
{
    public function __construct(
        protected CampaignAnalyticsService $analytics,
        protected KpiAchievementService $kpiService,
    ) {}

    public function generateExecutiveSummaryPdf(?string $periodeMulai = null, ?string $periodeSelesai = null): \Barryvdh\DomPDF\Pdf
    {
        $summary = $this->getSummaryData($periodeMulai, $periodeSelesai);
        $campaigns = $this->getCampaignData($periodeMulai, $periodeSelesai);

        $pdf = Pdf::loadView('reports.executive-summary', [
            'summary' => $summary,
            'campaigns' => $campaigns,
            'periodeMulai' => $periodeMulai,
            'periodeSelesai' => $periodeSelesai,
            'generatedAt' => now()->format('d M Y H:i'),
            'generatedBy' => auth()->user()->nama_lengkap ?? 'System',
        ]);

        $pdf->setPaper('a4', 'portrait');

        return $pdf;
    }

    public function generateCampaignReportPdf(int $campaignId, ?string $periodeMulai = null, ?string $periodeSelesai = null): \Barryvdh\DomPDF\Pdf
    {
        $campaign = Campaign::findOrFail($campaignId);
        $analytics = $this->analytics->analyzeCampaign($campaignId);
        $achievements = $this->kpiService->getCampaignAchievements($campaignId);

        $pdf = Pdf::loadView('reports.campaign-report', [
            'campaign' => $campaign,
            'analytics' => $analytics,
            'achievements' => $achievements,
            'generatedAt' => now()->format('d M Y H:i'),
            'generatedBy' => auth()->user()->nama_lengkap ?? 'System',
        ]);

        $pdf->setPaper('a4', 'portrait');

        return $pdf;
    }

    protected function getSummaryData(?string $periodeMulai, ?string $periodeSelesai): array
    {
        $query = Campaign::with(['anggarans', 'kpiParameters', 'matrikIklanHarians']);

        if ($periodeMulai) {
            $query->where('periode_mulai', '>=', $periodeMulai);
        }
        if ($periodeSelesai) {
            $query->where('periode_selesai', '<=', $periodeSelesai);
        }

        $campaigns = $query->where('status', 'Aktif')->get();

        $totalRealisasi = Anggaran::whereIn('status_workflow', ['Approve', 'Realisasi', 'Closed'])
            ->sum('nominal_realisasi');

        $kpiValues = $campaigns->map(
            fn (Campaign $c) => $this->analytics->analyzeCampaign($c->id)['avg_kpi_pct']
        );
        $globalKpi = $kpiValues->isNotEmpty() ? round($kpiValues->avg(), 2) : 0;

        $sisaSaldo = Anggaran::whereIn('status_workflow', ['Approve', 'Realisasi', 'Closed'])
            ->sum('sisa_saldo');

        return [
            'total_campaign_aktif' => $campaigns->count(),
            'total_realisasi_anggaran' => (float) $totalRealisasi,
            'global_kpi_achievement' => $globalKpi,
            'sisa_saldo_divisi' => (float) $sisaSaldo,
        ];
    }

    protected function getCampaignData(?string $periodeMulai, ?string $periodeSelesai): array
    {
        return $this->analytics->analyzeAllActive()
            ->filter(function ($item) use ($periodeMulai, $periodeSelesai) {
                if ($periodeMulai && $item['periode_mulai'] < $periodeMulai) {
                    return false;
                }
                if ($periodeSelesai && $item['periode_selesai'] > $periodeSelesai) {
                    return false;
                }

                return true;
            })
            ->values()
            ->toArray();
    }

    public function formatRupiah(float $value): string
    {
        return 'Rp '.number_format($value, 0, ',', '.');
    }

    public function logExport(string $format, string $tipe, ?string $periodeMulai, ?string $periodeSelesai): void
    {
        AuditLog::log(
            jenisAktivitas: 'Export',
            namaModul: 'Reporting',
            dataBefore: null,
            dataAfter: [
                'format' => $format,
                'tipe' => $tipe,
                'periode_mulai' => $periodeMulai,
                'periode_selesai' => $periodeSelesai,
            ],
            ipAddress: request()->ip(),
            userId: auth()->id(),
        );
    }
}
