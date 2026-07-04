<?php

namespace App\Observers;

use App\Models\AuditLog;
use App\Models\Campaign;

class CampaignObserver
{
    public function created(Campaign $campaign): void
    {
        AuditLog::log(
            jenisAktivitas: 'Create',
            namaModul: 'Campaign',
            dataBefore: null,
            dataAfter: $campaign->toArray(),
            ipAddress: request()->ip(),
            userId: auth()->id(),
        );
    }

    public function updated(Campaign $campaign): void
    {
        AuditLog::log(
            jenisAktivitas: 'Edit',
            namaModul: 'Campaign',
            dataBefore: $campaign->getOriginal(),
            dataAfter: $campaign->getAttributes(),
            ipAddress: request()->ip(),
            userId: auth()->id(),
        );
    }

    public function deleted(Campaign $campaign): void
    {
        AuditLog::log(
            jenisAktivitas: 'Delete',
            namaModul: 'Campaign',
            dataBefore: $campaign->toArray(),
            dataAfter: null,
            ipAddress: request()->ip(),
            userId: auth()->id(),
        );
    }
}
