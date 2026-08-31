<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Quote extends Model
{
    protected $fillable = ['asset_id', 'quoted_at', 'price', 'source'];

    protected function casts(): array
    {
        return ['quoted_at' => 'date', 'price' => 'decimal:8'];
    }

    public function asset(): BelongsTo
    {
        return $this->belongsTo(Asset::class);
    }
}
