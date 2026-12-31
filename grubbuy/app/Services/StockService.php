<?php

namespace App\Services;

use App\Models\Order;
use App\Models\Product;
use DomainException;

/**
 * Layanan pengelolaan stok fisik dan stok cadangan (Modul Raiswa).
 * Semua metode ini dipanggil di dalam transaksi database setelah baris Product dikunci (lockForUpdate).
 */
class StockService
{
    /**
     * Menambah atau mengurangi stok cadangan tanpa mengubah stok fisik.
     * Contoh: gabung 2 unit => +2 cadangan; ubah 2 jadi 3 => +1 cadangan; batal 3 => -3 cadangan.
     */
    public function reserveDelta(Product $lockedProduct, int $deltaUnits): void
    {
        if ($deltaUnits === 0) {
            return;
        }

        if ($deltaUnits > 0) {
            $available = $lockedProduct->available_stock;
            if ($deltaUnits > $available) {
                throw new DomainException("Stok tersedia tidak mencukupi (tersisa {$available} unit).");
            }

            $lockedProduct->reserved_stock = (int) $lockedProduct->reserved_stock + $deltaUnits;
            $lockedProduct->save();

            return;
        }

        $release = abs($deltaUnits);
        $lockedProduct->reserved_stock = max(0, (int) $lockedProduct->reserved_stock - $release);
        $lockedProduct->save();
    }

    /**
     * Saat pembayaran disetujui admin: kurangi stok fisik dan stok cadangan tepat sekali.
     * Stok tersedia (fisik - cadangan) tetap konsisten dan persetujuan ganda tidak memotong ulang.
     */
    public function deductPaidStockOnce(Product $lockedProduct, Order $lockedOrder): void
    {
        if ($lockedOrder->stock_deducted) {
            return;
        }

        $qty = (int) $lockedOrder->quantity;
        if ((int) $lockedProduct->physical_stock < $qty) {
            throw new DomainException('Stok fisik produk tidak mencukupi untuk menyelesaikan pembayaran.');
        }

        $lockedProduct->physical_stock = (int) $lockedProduct->physical_stock - $qty;
        $lockedProduct->reserved_stock = max(0, (int) $lockedProduct->reserved_stock - $qty);
        $lockedProduct->save();

        $lockedOrder->stock_deducted = true;
        $lockedOrder->save();
    }

    /**
     * Saat pesanan dibatalkan sebelum tutup atau kedaluwarsa lewat tenggat:
     * lepaskan cadangan tepat sekali dan biarkan stok fisik tetap.
     */
    public function releaseReservedOnce(Product $lockedProduct, Order $lockedOrder): void
    {
        if ($lockedOrder->stock_released || $lockedOrder->stock_deducted) {
            return;
        }

        $qty = (int) $lockedOrder->quantity;
        $lockedProduct->reserved_stock = max(0, (int) $lockedProduct->reserved_stock - $qty);
        $lockedProduct->save();

        $lockedOrder->stock_released = true;
        $lockedOrder->save();
    }
}
