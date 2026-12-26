<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class DiscountTier extends Model
{
    use HasFactory;

    protected $fillable = [
        'buy_group_id',
        'min_threshold',
        'discount_percent',
    ];

    protected function casts(): array
    {
        return [
            'min_threshold' => 'integer',
            'discount_percent' => 'integer',
        ];
    }

    public function buyGroup(): BelongsTo
    {
        return $this->belongsTo(BuyGroup::class);
    }
}
