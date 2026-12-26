<?php

namespace App\Services;

use App\Models\BuyGroup;
use App\Models\Order;

/**
 * Layanan tunggal perhitungan harga dan diskon bertingkat (Modul Malik).
 * Dipakai bersama oleh beranda, katalog, detail grup, pesanan, penutupan otomatis, dan laporan.
 */
class PricingService
{
    /**
     * Tingkat diskon bawaan sesuai dokumen spesifikasi UAS:
     * 1-4 => 0%, 5-9 => 5%, 10-19 => 10%, >=20 => 20%.
     */
    public static function defaultTiersForQuota(int $quota): array
    {
        $defaults = [
            ['min_threshold' => 5, 'discount_percent' => 5],
            ['min_threshold' => 10, 'discount_percent' => 10],
            ['min_threshold' => 20, 'discount_percent' => 20],
        ];

        return array_values(array_filter(
            $defaults,
            fn (array $tier) => $tier['min_threshold'] <= max(1, $quota)
        ));
    }

    /**
     * Harga per unit = bulatkan ke rupiah terdekat (half-up) dari harga dasar * (100 - persentase) / 100.
     */
    public function unitPriceForDiscount(int $basePrice, int $discountPercent): int
    {
        $clamped = max(0, min(99, $discountPercent));

        return (int) round($basePrice * (100 - $clamped) / 100, 0, PHP_ROUND_HALF_UP);
    }

    /**
     * Mengambil satu tingkat diskon tertinggi yang terpenuhi (tidak menjumlahkan diskon).
     */
    public function resolveDiscountPercent(iterable $tiers, int $metricCount): int
    {
        $best = 0;

        foreach ($tiers as $tier) {
            $threshold = (int) (is_array($tier) ? $tier['min_threshold'] : $tier->min_threshold);
            $percent = (int) (is_array($tier) ? $tier['discount_percent'] : $tier->discount_percent);

            if ($metricCount >= $threshold && $percent > $best) {
                $best = $percent;
            }
        }

        return $best;
    }

    /**
     * Menghitung ringkasan lengkap status kuota, harga saat ini, target berikutnya,
     * serta simulasi estimasi setelah pembeli bergabung / mengubah jumlah.
     */
    public function summarizeGroup(
        BuyGroup $group,
        ?Order $viewerOrder = null,
        ?int $simulatedBuyerQty = null
    ): array {
        $tiers = $group->relationLoaded('discountTiers')
            ? $group->discountTiers->sortBy('min_threshold')->values()
            : $group->discountTiers()->orderBy('min_threshold')->get();

        $basePrice = (int) $group->base_price;
        $quota = max(1, (int) $group->quota);

        if ($group->status === 'closed' && $group->final_unit_price !== null) {
            $unitsOrdered = (int) ($group->final_units_count ?? 0);
            $participantsCount = (int) ($group->final_participants_count ?? 0);
            $metricCount = $group->isParticipantBasis() ? $participantsCount : $unitsOrdered;
            $discountPercent = (int) ($group->final_discount_percent ?? 0);
            $unitPrice = (int) $group->final_unit_price;
        } else {
            $activeOrders = $group->relationLoaded('orders')
                ? $group->orders->where('status', '!=', 'cancelled')
                : ($group->relationLoaded('activeOrders')
                    ? $group->activeOrders
                    : $group->activeOrders()->get());

            $unitsOrdered = (int) $activeOrders->sum('quantity');
            $participantsCount = (int) $activeOrders->pluck('user_id')->unique()->count();
            $metricCount = $group->isParticipantBasis() ? $participantsCount : $unitsOrdered;
            $discountPercent = $this->resolveDiscountPercent($tiers, $metricCount);
            $unitPrice = $this->unitPriceForDiscount($basePrice, $discountPercent);
        }

        $remainingQuota = max(0, $quota - $unitsOrdered);
        $rawProgress = ($unitsOrdered / $quota) * 100;
        $progressPercent = min(100.0, round($rawProgress, 1));
        $progressDisplay = fmod($progressPercent, 1.0) === 0.0
            ? number_format($progressPercent, 0, ',', '.')
            : number_format($progressPercent, 1, ',', '.');

        $activeTier = null;
        $nextTier = null;
        foreach ($tiers as $tier) {
            if ($metricCount >= (int) $tier->min_threshold) {
                $activeTier = $tier;
            } elseif ($nextTier === null) {
                $nextTier = $tier;
            }
        }

        $neededForNext = $nextTier ? max(0, (int) $nextTier->min_threshold - $metricCount) : 0;
        $nextTierUnreachable = false;
        if ($nextTier && $group->isParticipantBasis() && $neededForNext > $remainingQuota && $group->status !== 'closed') {
            $nextTierUnreachable = true;
        }

        $simulation = null;
        if ($simulatedBuyerQty !== null && $simulatedBuyerQty > 0) {
            $existingActive = ($viewerOrder && $viewerOrder->status !== 'cancelled');
            $existingQty = $existingActive ? (int) $viewerOrder->quantity : 0;
            $existingParticipant = $existingActive ? 1 : 0;

            $simUnits = max(0, $unitsOrdered - $existingQty + $simulatedBuyerQty);
            $simParticipants = max(0, $participantsCount - $existingParticipant + 1);
            $simMetric = $group->isParticipantBasis() ? $simParticipants : $simUnits;
            $simDiscount = $this->resolveDiscountPercent($tiers, $simMetric);
            $simUnitPrice = $this->unitPriceForDiscount($basePrice, $simDiscount);

            $simulation = [
                'quantity' => $simulatedBuyerQty,
                'units_after' => $simUnits,
                'participants_after' => $simParticipants,
                'metric_after' => $simMetric,
                'discount_percent' => $simDiscount,
                'unit_price' => $simUnitPrice,
                'total_price' => $simUnitPrice * $simulatedBuyerQty,
                'savings_total' => max(0, ($basePrice - $simUnitPrice) * $simulatedBuyerQty),
                'price_changes' => $simUnitPrice !== $unitPrice,
            ];
        }

        return [
            'base_price' => $basePrice,
            'quota' => $quota,
            'units_ordered' => $unitsOrdered,
            'participants_count' => $participantsCount,
            'metric_count' => $metricCount,
            'basis_noun' => $group->basisNoun(),
            'basis_label' => $group->basisLabel(),
            'remaining_quota' => $remainingQuota,
            'is_full' => $remainingQuota <= 0,
            'progress_percent' => $progressPercent,
            'progress_display' => $progressDisplay,
            'discount_percent' => $discountPercent,
            'unit_price' => $unitPrice,
            'savings_per_unit' => max(0, $basePrice - $unitPrice),
            'active_tier' => $activeTier,
            'next_tier' => $nextTier,
            'needed_for_next' => $neededForNext,
            'next_tier_unreachable' => $nextTierUnreachable,
            'tiers' => $tiers,
            'simulation' => $simulation,
        ];
    }
}
