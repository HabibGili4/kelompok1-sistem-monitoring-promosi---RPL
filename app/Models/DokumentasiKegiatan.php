<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;

class DokumentasiKegiatan extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'dokumentasi_kegiatans';

    protected $fillable = [
        'campaign_id',
        'user_id',
        'nama_kegiatan',
        'tanggal_kegiatan',
        'lokasi',
        'pic_kegiatan',
        'anggaran_kegiatan',
        'jumlah_peserta',
        'deskripsi_hasil',
        'path_file',
        'format_file',
        'ukuran_file_mb',
    ];

    protected $casts = [
        'tanggal_kegiatan' => 'date',
        'anggaran_kegiatan' => 'decimal:2',
        'jumlah_peserta' => 'integer',
        'ukuran_file_mb' => 'decimal:2',
    ];

    public function campaign(): BelongsTo
    {
        return $this->belongsTo(Campaign::class);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
