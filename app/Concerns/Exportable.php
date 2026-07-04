<?php

namespace App\Concerns;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Validation\ValidationException;

trait Exportable
{
    public function validateDateRange(?string $from, ?string $to): void
    {
        if (blank($from) && blank($to)) {
            return;
        }

        $start = $from ? Carbon::parse($from) : now()->subMonths(12);
        $end = $to ? Carbon::parse($to) : now();

        if ($start->diffInMonths($end) > 12) {
            throw ValidationException::withMessages([
                'periode' => 'Batas maksimal ekspor data adalah 12 bulan (1 tahun). Silakan perkecil rentang periode.',
            ]);
        }
    }

    public function applyDateLimit(Builder $query, string $dateColumn, ?string $from, ?string $to): Builder
    {
        if (filled($from)) {
            $query->where($dateColumn, '>=', $from);
        } else {
            $query->where($dateColumn, '>=', now()->subMonths(12));
        }

        if (filled($to)) {
            $query->where($dateColumn, '<=', $to);
        }

        return $query;
    }
}
