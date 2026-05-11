<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class AiProductBundle extends Model
{
    protected $fillable = [
        'user_id',
        'name',
        'confidence_score',
        'reason',
        'product_ids',
        'meta',
    ];

    protected function casts(): array
    {
        return [
            'confidence_score' => 'decimal:2',
            'product_ids' => 'array',
            'meta' => 'array',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}

