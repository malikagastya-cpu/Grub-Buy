<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class BuyGroup extends Model
{
    use HasFactory;

    protected $fillable = [
        'product_id',
        'base_price',
        'discount_basis',
        'quota',
        'starts_at',
        'ends_at',
        'status',
        'closed_at',
        'final_participants_count',
        'final_units_count',
        'final_discount_percent',
        'final_unit_price',
    ];

    protected function casts(): array
    {
        return [
            'base_price' => 'integer',
            'quota' => 'integer',
            'starts_at' => 'datetime',
            'ends_at' => 'datetime',
            'closed_at' => 'datetime',
            'final_participants_count' => 'integer',
            'final_units_count' => 'integer',
            'final_discount_percent' => 'integer',
            'final_unit_price' => 'integer',
        ];
    }

    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class);
    }

    public function discountTiers(): HasMany
    {
        return $this->hasMany(DiscountTier::class)->orderBy('min_threshold');
    }

    public function orders(): HasMany
    {
        return $this->hasMany(Order::class);
    }

    public function activeOrders(): HasMany
    {
        return $this->hasMany(Order::class)->where('status', '!=', 'cancelled');
    }

    public function isUnitBasis(): bool
    {
        return $this->discount_basis === 'unit';
    }

    public function isParticipantBasis(): bool
    {
        return $this->discount_basis === 'participant';
    }

    public function basisNoun(): string
    {
        return $this->isParticipantBasis() ? 'peserta' : 'unit';
    }

    public function basisLabel(): string
    {
        return $this->isParticipantBasis() ? 'Jumlah peserta unik' : 'Total unit dipesan';
    }

    /**
     * Memeriksa jam server secara langsung apakah grup sedang dalam jendela terbuka.
     * Waktu mulai termasuk dalam periode, tepat pada waktu tutup sudah tertutup.
     */
    public function isOpenAtServerClock(?Carbon $now = null): bool
    {
        $clock = $now ?? Carbon::now('Asia/Jakarta');

        if (in_array($this->status, ['closed', 'cancelled'], true)) {
            return false;
        }

        return $clock->greaterThanOrEqualTo($this->starts_at)
            && $clock->lessThan($this->ends_at);
    }

    public function isLockedForRuleChanges(): bool
    {
        if (in_array($this->status, ['closed', 'cancelled'], true)) {
            return true;
        }

        if ($this->relationLoaded('orders')) {
            return $this->orders->where('status', '!=', 'cancelled')->isNotEmpty();
        }

        return $this->activeOrders()->exists();
    }
}
