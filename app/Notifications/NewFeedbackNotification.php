<?php

namespace App\Notifications;

use App\Models\Feedback;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Notification;

class NewFeedbackNotification extends Notification implements ShouldQueue
{
    use Queueable;

    public function __construct(
        public Feedback $feedback,
    ) {}

    public function via(object $notifiable): array
    {
        return ['database'];
    }

    public function toDatabase(object $notifiable): array
    {
        $campaignName = $this->feedback->campaign?->nama_campaign ?? '(tanpa campaign)';
        $authorName = $this->feedback->user?->nama_lengkap ?? 'Seseorang';

        return [
            'jenis' => 'feedback_baru',
            'feedback_id' => $this->feedback->id,
            'campaign_id' => $this->feedback->campaign_id,
            'message' => "Feedback baru dari {$authorName} untuk campaign \"{$campaignName}\".",
            'url' => route('filament.admin.resources.feedback.edit', ['record' => $this->feedback->id]) ?: null,
        ];
    }
}
