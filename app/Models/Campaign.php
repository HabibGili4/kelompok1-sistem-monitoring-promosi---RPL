<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class Campaign extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'user_id',
        'nama_campaign',
        'periode_mulai',
        'periode_selesai',
        'jenis_campaign',
        'target_kpi_awal',
        'alokasi_anggaran_awal',
        'status',
        'deskripsi',
    ];

    protected $casts = [
        'periode_mulai' => 'date',
        'periode_selesai' => 'date',
        'target_kpi_awal' => 'decimal:2',
        'alokasi_anggaran_awal' => 'decimal:2',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function anggarans(): HasMany
    {
        return $this->hasMany(Anggaran::class);
    }

    public function matrikIklanHarians(): HasMany
    {
        return $this->hasMany(MatrikIklanHarian::class);
    }

    public function kpiParameters(): HasMany
    {
        return $this->hasMany(KpiParameter::class);
    }

    public function dokumentasiKegiatans(): HasMany
    {
        return $this->hasMany(DokumentasiKegiatan::class);
    }

    public function feedbacks(): HasMany
    {
        return $this->hasMany(Feedback::class);
    }
}
