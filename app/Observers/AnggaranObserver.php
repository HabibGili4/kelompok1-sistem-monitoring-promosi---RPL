<?php

namespace App\Observers;

use App\Models\Anggaran;
use App\Models\AuditLog;
use App\Notifications\BudgetApprovalNotification;

class AnggaranObserver
{
    public function created(Anggaran $anggaran): void
    {
        $jenis = 'Create';
        AuditLog::log(
            jenisAktivitas: $jenis,
            namaModul: 'Anggaran',
            dataBefore: null,
            dataAfter: $anggaran->toArray(),
            ipAddress: request()->ip(),
            userId: auth()->id(),
        );
    }

    public function updated(Anggaran $anggaran): void
    {
        $jenis = in_array($anggaran->status_workflow, ['Approve', 'Realisasi'])
            ? 'Approval'
            : (in_array($anggaran->status_workflow, ['Tolak'])
                ? 'Reject'
                : 'Edit');

        AuditLog::log(
            jenisAktivitas: $jenis,
            namaModul: 'Anggaran',
            dataBefore: $anggaran->getOriginal(),
            dataAfter: $anggaran->getAttributes(),
            ipAddress: request()->ip(),
            userId: auth()->id(),
        );

        if (in_array($anggaran->status_workflow, ['Approve', 'Tolak', 'Realisasi'])) {
            $anggaran->user?->notify(new BudgetApprovalNotification($anggaran, $anggaran->status_workflow));
        }
    }

    public function deleted(Anggaran $anggaran): void
    {
        AuditLog::log(
            jenisAktivitas: 'Delete',
            namaModul: 'Anggaran',
            dataBefore: $anggaran->toArray(),
            dataAfter: null,
            ipAddress: request()->ip(),
            userId: auth()->id(),
        );
    }
}
