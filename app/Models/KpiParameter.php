<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;

class KpiParameter extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'user_id',
        'campaign_id',
        'nama_indikator',
        'rumus_formula',
        'target_kuantitatif',
        'periode',
    ];

    protected $casts = [
        'target_kuantitatif' => 'decimal:2',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function campaign(): BelongsTo
    {
        return $this->belongsTo(Campaign::class);
    }

    // Kalkulasi achievement % based on aggregated matrik data
    public function calculateAchievement(float $actualValue): float
    {
        if ($this->target_kuantitatif <= 0) {
            return 0.0;
        }

        return round(($actualValue / (float) $this->target_kuantitatif) * 100, 2);
    }
}
