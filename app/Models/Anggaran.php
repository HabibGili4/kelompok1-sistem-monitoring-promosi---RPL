<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;

class Anggaran extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'campaign_id',
        'user_id',
        'approver_id',
        'nominal_diajukan',
        'nominal_realisasi',
        'sisa_saldo',
        'status_workflow',
        'alasan_penolakan',
        'tanggal_pengajuan',
        'tanggal_approve',
        'tanggal_closed',
    ];

    protected $casts = [
        'nominal_diajukan' => 'decimal:2',
        'nominal_realisasi' => 'decimal:2',
        'sisa_saldo' => 'decimal:2',
        'tanggal_pengajuan' => 'datetime',
        'tanggal_approve' => 'datetime',
        'tanggal_closed' => 'datetime',
    ];

    public function campaign(): BelongsTo
    {
        return $this->belongsTo(Campaign::class);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function approver(): BelongsTo
    {
        return $this->belongsTo(User::class, 'approver_id');
    }

    // Auto-calculate sisa_saldo
    public function calculateSisaSaldo(): float
    {
        return max(0, (float) $this->nominal_diajukan - (float) $this->nominal_realisasi);
    }

    // Progress percentage realisas
    public function getRealisasiPercentageAttribute(): float
    {
        if ($this->nominal_diajukan <= 0) {
            return 0.0;
        }

        return round(((float) $this->nominal_realisasi / (float) $this->nominal_diajukan) * 100, 2);
    }
}
