<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;

class MatrikIklanHarian extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'matrik_iklan_harians';

    protected $fillable = [
        'campaign_id',
        'saluran_promosi_id',
        'user_id',
        'tanggal_input',
        'reach',
        'impression',
        'click',
    ];

    protected $casts = [
        'tanggal_input' => 'date',
        'reach' => 'integer',
        'impression' => 'integer',
        'click' => 'integer',
    ];

    public function campaign(): BelongsTo
    {
        return $this->belongsTo(Campaign::class);
    }

    public function saluranPromosi(): BelongsTo
    {
        return $this->belongsTo(SaluranPromosi::class);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
