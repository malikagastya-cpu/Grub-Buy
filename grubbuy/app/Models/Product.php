<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Product extends Model
{
    use HasFactory;

    protected $fillable = [
        'category_id',
        'name',
        'slug',
        'image_path',
        'description',
        'price',
        'physical_stock',
        'reserved_stock',
        'status',
    ];

    protected function casts(): array
    {
        return [
            'price' => 'integer',
            'physical_stock' => 'integer',
            'reserved_stock' => 'integer',
        ];
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    public function buyGroups(): HasMany
    {
        return $this->hasMany(BuyGroup::class);
    }

    public function openBuyGroup(): HasOne
    {
        return $this->hasOne(BuyGroup::class)->whereIn('status', ['scheduled', 'active']);
    }

    public function getAvailableStockAttribute(): int
    {
        return max(0, (int) $this->physical_stock - (int) $this->reserved_stock);
    }

    public function imageUrl(): string
    {
        if (! $this->image_path) {
            return asset('images/products/placeholder.png');
        }

        if (str_starts_with($this->image_path, 'images/')) {
            $path = $this->image_path;
            if (str_ends_with(strtolower($path), '.svg')) {
                $pngPath = preg_replace('/\.svg$/i', '.png', $path);
                if ($pngPath && file_exists(public_path($pngPath))) {
                    return asset($pngPath);
                }
                $path = $pngPath ?: $path;
            }

            if (file_exists(public_path($path))) {
                return asset($path);
            }

            return asset('images/products/placeholder.png');
        }

        return route('media.public', ['path' => $this->image_path]);
    }
}
