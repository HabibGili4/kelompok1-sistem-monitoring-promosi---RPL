<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class SaluranPromosi extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'saluran_promosis';

    protected $fillable = [
        'nama_saluran',
        'status',
    ];

    public function matrikIklanHarians(): HasMany
    {
        return $this->hasMany(MatrikIklanHarian::class);
    }
}
