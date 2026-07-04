<?php

namespace App\Observers;

use App\Models\AuditLog;
use App\Models\Feedback;
use App\Models\User;
use App\Notifications\NewFeedbackNotification;

class FeedbackObserver
{
    public function created(Feedback $feedback): void
    {
        AuditLog::log(
            jenisAktivitas: 'Feedback',
            namaModul: 'Feedback',
            dataBefore: null,
            dataAfter: $feedback->toArray(),
            ipAddress: request()->ip(),
            userId: auth()->id(),
        );

        $author = $feedback->user;
        $isDireksi = $author?->hasAnyRole(['direktur', 'wakil_direktur']);

        if ($isDireksi) {
            $recipients = User::role('admin_promosi')->get();

            foreach ($recipients as $recipient) {
                $recipient->notify(new NewFeedbackNotification($feedback));
            }
        }
    }

    public function updated(Feedback $feedback): void
    {
        if ($feedback->isDirty('is_locked') && $feedback->is_locked) {
            $feedback->tanggal_feedback = now();
        }

        AuditLog::log(
            jenisAktivitas: 'Feedback',
            namaModul: 'Feedback',
            dataBefore: $feedback->getOriginal(),
            dataAfter: $feedback->getAttributes(),
            ipAddress: request()->ip(),
            userId: auth()->id(),
        );
    }
}
