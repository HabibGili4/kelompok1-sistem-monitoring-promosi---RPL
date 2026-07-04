<?php

namespace App\Observers;

use App\Models\AuditLog;
use App\Models\DokumentasiKegiatan;

class DokumentasiKegiatanObserver
{
    public function created(DokumentasiKegiatan $dok): void
    {
        AuditLog::log(
            jenisAktivitas: 'Create',
            namaModul: 'Dokumentasi',
            dataBefore: null,
            dataAfter: $dok->toArray(),
            ipAddress: request()->ip(),
            userId: auth()->id(),
        );
    }

    public function updated(DokumentasiKegiatan $dok): void
    {
        AuditLog::log(
            jenisAktivitas: 'Edit',
            namaModul: 'Dokumentasi',
            dataBefore: $dok->getOriginal(),
            dataAfter: $dok->getAttributes(),
            ipAddress: request()->ip(),
            userId: auth()->id(),
        );
    }

    public function deleted(DokumentasiKegiatan $dok): void
    {
        AuditLog::log(
            jenisAktivitas: 'Delete',
            namaModul: 'Dokumentasi',
            dataBefore: $dok->toArray(),
            dataAfter: null,
            ipAddress: request()->ip(),
            userId: auth()->id(),
        );
    }
}
