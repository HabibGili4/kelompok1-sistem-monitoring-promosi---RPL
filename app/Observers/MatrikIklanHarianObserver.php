<?php

namespace App\Observers;

use App\Models\AuditLog;
use App\Models\MatrikIklanHarian;

class MatrikIklanHarianObserver
{
    public function created(MatrikIklanHarian $matrik): void
    {
        AuditLog::log(
            jenisAktivitas: 'Create',
            namaModul: 'Matrik',
            dataBefore: null,
            dataAfter: $matrik->toArray(),
            ipAddress: request()->ip(),
            userId: auth()->id(),
        );
    }

    public function updated(MatrikIklanHarian $matrik): void
    {
        AuditLog::log(
            jenisAktivitas: 'Edit',
            namaModul: 'Matrik',
            dataBefore: $matrik->getOriginal(),
            dataAfter: $matrik->getAttributes(),
            ipAddress: request()->ip(),
            userId: auth()->id(),
        );
    }

    public function deleted(MatrikIklanHarian $matrik): void
    {
        AuditLog::log(
            jenisAktivitas: 'Delete',
            namaModul: 'Matrik',
            dataBefore: $matrik->toArray(),
            dataAfter: null,
            ipAddress: request()->ip(),
            userId: auth()->id(),
        );
    }
}
