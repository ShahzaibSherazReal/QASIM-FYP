<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class RiskAnalysis extends Model
{
    protected $table = 'risk_analysis';

    protected $fillable = [
        'user_id',
        'order_id',
        'risk_score',
        'summary',
        'metadata',
    ];

    protected function casts(): array
    {
        return [
            'risk_score' => 'decimal:2',
            'metadata' => 'array',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function order(): BelongsTo
    {
        return $this->belongsTo(Order::class);
    }
}
