<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Order extends Model
{
    use HasFactory;

    protected $fillable = [
        'order_number',
        'buy_group_id',
        'user_id',
        'product_name_snapshot',
        'base_unit_price',
        'final_discount_percent',
        'final_unit_price',
        'quantity',
        'total_amount',
        'recipient_name',
        'recipient_phone',
        'shipping_address',
        'status',
        'stock_released',
        'stock_deducted',
        'payment_due_at',
        'paid_at',
        'courier_name',
        'tracking_number',
        'shipped_at',
        'completed_at',
        'cancelled_at',
        'expired_at',
    ];

    protected function casts(): array
    {
        return [
            'base_unit_price' => 'integer',
            'final_discount_percent' => 'integer',
            'final_unit_price' => 'integer',
            'quantity' => 'integer',
            'total_amount' => 'integer',
            'stock_released' => 'boolean',
            'stock_deducted' => 'boolean',
            'payment_due_at' => 'datetime',
            'paid_at' => 'datetime',
            'shipped_at' => 'datetime',
            'completed_at' => 'datetime',
            'cancelled_at' => 'datetime',
            'expired_at' => 'datetime',
        ];
    }

    public function buyGroup(): BelongsTo
    {
        return $this->belongsTo(BuyGroup::class);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function payments(): HasMany
    {
        return $this->hasMany(Payment::class)->orderByDesc('attempt_number');
    }

    public function latestPayment(): HasOne
    {
        return $this->hasOne(Payment::class)->latestOfMany('attempt_number');
    }

    public function events(): HasMany
    {
        return $this->hasMany(OrderEvent::class)->orderByDesc('created_at')->orderByDesc('id');
    }

    public function isPaidRevenue(): bool
    {
        return $this->paid_at !== null && in_array($this->status, ['paid', 'processing', 'shipped', 'completed'], true);
    }

    public function savingsAmount(): int
    {
        $unitPrice = $this->final_unit_price;
        if ($unitPrice === null) {
            return 0;
        }

        return max(0, ((int) $this->base_unit_price - (int) $unitPrice) * (int) $this->quantity);
    }
}
