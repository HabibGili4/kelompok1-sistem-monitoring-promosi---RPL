<?php

namespace App\Console\Commands;

use App\Models\Campaign;
use App\Notifications\KpiDeadlineNotification;
use Illuminate\Console\Command;

class CheckKpiDeadlines extends Command
{
    protected $signature = 'monika:check-kpi-deadlines';

    protected $description = 'Kirim notifikasi untuk campaign yang mendekati batas waktu KPI (H-3 dan H-1)';

    public function handle(): int
    {
        $targetDays = [3, 1];
        $now = now()->startOfDay();
        $sent = 0;

        foreach ($targetDays as $days) {
            $targetDate = $now->copy()->addDays($days);

            $campaigns = Campaign::query()
                ->whereDate('periode_selesai', $targetDate)
                ->where('status', 'Aktif')
                ->get();

            foreach ($campaigns as $campaign) {
                $campaign->user?->notify(new KpiDeadlineNotification($campaign, $days));
                $sent++;
            }
        }

        $this->info("{$sent} pemberitahuan deadline KPI terkirim.");

        return Command::SUCCESS;
    }
}
