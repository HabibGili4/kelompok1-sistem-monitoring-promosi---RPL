<?php

namespace App\Observers;

use App\Models\AuditLog;
use App\Models\KpiParameter;

class KpiParameterObserver
{
    public function created(KpiParameter $kpi): void
    {
        AuditLog::log(
            jenisAktivitas: 'Create',
            namaModul: 'KPI',
            dataBefore: null,
            dataAfter: $kpi->toArray(),
            ipAddress: request()->ip(),
            userId: auth()->id(),
        );
    }

    public function updated(KpiParameter $kpi): void
    {
        AuditLog::log(
            jenisAktivitas: 'Edit',
            namaModul: 'KPI',
            dataBefore: $kpi->getOriginal(),
            dataAfter: $kpi->getAttributes(),
            ipAddress: request()->ip(),
            userId: auth()->id(),
        );
    }

    public function deleted(KpiParameter $kpi): void
    {
        AuditLog::log(
            jenisAktivitas: 'Delete',
            namaModul: 'KPI',
            dataBefore: $kpi->toArray(),
            dataAfter: null,
            ipAddress: request()->ip(),
            userId: auth()->id(),
        );
    }
}
