<?php

namespace App\Notifications;

use App\Models\Anggaran;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Notification;

class BudgetApprovalNotification extends Notification implements ShouldQueue
{
    use Queueable;

    public function __construct(
        public Anggaran $anggaran,
        public string $status,
    ) {}

    public function via(object $notifiable): array
    {
        return ['database'];
    }

    public function toDatabase(object $notifiable): array
    {
        $campaignName = $this->anggaran->campaign?->nama_campaign ?? '(tanpa campaign)';

        $label = match ($this->status) {
            'Approve' => 'Disetujui',
            'Tolak' => 'Ditolak',
            'Realisasi' => 'Direalisasikan',
            default => $this->status,
        };

        return [
            'jenis' => 'anggaran_approval',
            'anggaran_id' => $this->anggaran->id,
            'campaign_id' => $this->anggaran->campaign_id,
            'message' => 'Anggaran Rp'.number_format((float) $this->anggaran->nominal_diajukan, 0, ',', '.')." untuk campaign {$campaignName} telah {$label}.",
            'status' => $this->status,
            'url' => route('filament.admin.resources.anggarans.edit', ['record' => $this->anggaran->id]) ?: null,
        ];
    }
}
