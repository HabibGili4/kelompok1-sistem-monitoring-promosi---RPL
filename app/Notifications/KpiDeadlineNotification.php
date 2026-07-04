<?php

namespace App\Notifications;

use App\Models\Campaign;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Notification;

class KpiDeadlineNotification extends Notification implements ShouldQueue
{
    use Queueable;

    public function __construct(
        public Campaign $campaign,
        public int $daysRemaining,
    ) {}

    public function via(object $notifiable): array
    {
        return ['database'];
    }

    public function toDatabase(object $notifiable): array
    {
        return [
            'jenis' => 'kpi_deadline',
            'campaign_id' => $this->campaign->id,
            'message' => "Campaign \"{$this->campaign->nama_campaign}\" akan berakhir dalam {$this->daysRemaining} hari (hingga {$this->campaign->periode_selesai->format('d M Y')}). Segera lengkapi data KPI.",
            'days_remaining' => $this->daysRemaining,
            'url' => route('filament.admin.resources.campaigns.edit', ['record' => $this->campaign->id]) ?: null,
        ];
    }
}
