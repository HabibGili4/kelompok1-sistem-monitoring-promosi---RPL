<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class AuditLog extends Model
{
    use HasFactory;

    protected $table = 'audit_logs';

    // No timestamps (only timestamp column from migration)
    public $timestamps = false;

    protected $fillable = [
        'user_id',
        'jenis_aktivitas',
        'nama_modul',
        'data_before',
        'data_after',
        'ip_address',
        'timestamp',
    ];

    protected $casts = [
        'data_before' => 'array',
        'data_after' => 'array',
        'timestamp' => 'datetime',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    // Static helper untuk mencatat aktivitas
    public static function log(
        string $jenisAktivitas,
        string $namaModul,
        ?array $dataBefore = null,
        ?array $dataAfter = null,
        ?string $ipAddress = null,
        ?int $userId = null
    ): self {
        return self::create([
            'user_id' => $userId,
            'jenis_aktivitas' => $jenisAktivitas,
            'nama_modul' => $namaModul,
            'data_before' => $dataBefore,
            'data_after' => $dataAfter,
            'ip_address' => $ipAddress,
            'timestamp' => now(),
        ]);
    }
}
