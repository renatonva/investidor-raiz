<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Transaction extends Model
{
    protected $fillable = ['portfolio_id', 'asset_id', 'type', 'traded_at', 'quantity', 'price', 'fees'];

    protected function casts(): array
    {
        return [
            'traded_at' => 'date',
            'quantity' => 'decimal:8',
            'price' => 'decimal:8',
            'fees' => 'decimal:8',
        ];
    }

    public function portfolio(): BelongsTo
    {
        return $this->belongsTo(Portfolio::class);
    }

    public function asset(): BelongsTo
    {
        return $this->belongsTo(Asset::class);
    }
}
