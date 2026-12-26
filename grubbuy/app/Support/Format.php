<?php

namespace App\Support;

use Carbon\Carbon;
use DateTimeInterface;

/**
 * Helper format tampilan seragam untuk mata uang Rupiah, waktu WIB, dan label status.
 * Disepakati bersama oleh seluruh modul (Malik, Raiswa, Yusuf).
 */
class Format
{
    public static function rupiah(int|float|null $amount): string
    {
        $rounded = (int) round((float) ($amount ?? 0), 0, PHP_ROUND_HALF_UP);

        return 'Rp' . number_format($rounded, 0, ',', '.');
    }

    public static function date(?DateTimeInterface $date): string
    {
        if (! $date) {
            return '-';
        }

        return Carbon::instance($date)->timezone('Asia/Jakarta')->translatedFormat('d M Y');
    }

    public static function dateTime(?DateTimeInterface $date): string
    {
        if (! $date) {
            return '-';
        }

        return Carbon::instance($date)->timezone('Asia/Jakarta')->translatedFormat('d M Y, H.i') . ' WIB';
    }

    public static function closingLabel(?DateTimeInterface $date): string
    {
        if (! $date) {
            return '-';
        }

        $target = Carbon::instance($date)->timezone('Asia/Jakarta');
        $now = Carbon::now('Asia/Jakarta');

        if ($target->isSameDay($now)) {
            return 'Berakhir hari ini ' . $target->format('H.i') . ' WIB';
        }

        if ($target->isSameDay($now->copy()->addDay())) {
            return 'Berakhir besok ' . $target->format('H.i') . ' WIB';
        }

        return 'Berakhir ' . $target->translatedFormat('d M Y') . ', ' . $target->format('H.i') . ' WIB';
    }

    public static function openingLabel(?DateTimeInterface $date): string
    {
        if (! $date) {
            return '-';
        }

        $target = Carbon::instance($date)->timezone('Asia/Jakarta');
        $now = Carbon::now('Asia/Jakarta');

        if ($target->isSameDay($now)) {
            return 'Mulai hari ini ' . $target->format('H.i') . ' WIB';
        }

        if ($target->isSameDay($now->copy()->addDay())) {
            return 'Mulai besok ' . $target->format('H.i') . ' WIB';
        }

        return 'Mulai ' . $target->translatedFormat('d M Y') . ', ' . $target->format('H.i') . ' WIB';
    }

    public static function orderStatusMeta(string $status): array
    {
        return match ($status) {
            'joined' => ['label' => 'Dipesan', 'tone' => 'info', 'icon' => 'users'],
            'awaiting_payment' => ['label' => 'Menunggu Pembayaran', 'tone' => 'warning', 'icon' => 'clock'],
            'payment_review' => ['label' => 'Verifikasi Pembayaran', 'tone' => 'primary', 'icon' => 'file-check'],
            'paid' => ['label' => 'Lunas', 'tone' => 'success', 'icon' => 'check-circle'],
            'processing' => ['label' => 'Dikemas', 'tone' => 'primary', 'icon' => 'box'],
            'shipped' => ['label' => 'Dikirim', 'tone' => 'info', 'icon' => 'truck'],
            'completed' => ['label' => 'Selesai', 'tone' => 'success', 'icon' => 'check-circle'],
            'cancelled' => ['label' => 'Dibatalkan', 'tone' => 'danger', 'icon' => 'x-circle'],
            'expired' => ['label' => 'Kedaluwarsa', 'tone' => 'danger', 'icon' => 'alert-circle'],
            default => ['label' => ucfirst($status), 'tone' => 'neutral', 'icon' => 'info'],
        };
    }

    public static function groupStatusMeta(string $status, bool $isFull = false): array
    {
        if ($status === 'active' && $isFull) {
            return ['label' => 'Sold Out', 'tone' => 'warning', 'icon' => 'lock'];
        }

        return match ($status) {
            'scheduled' => ['label' => 'Segera Hadir', 'tone' => 'info', 'icon' => 'calendar'],
            'active' => ['label' => 'Sedang Berlangsung', 'tone' => 'success', 'icon' => 'bolt'],
            'closed' => ['label' => 'Berakhir', 'tone' => 'neutral', 'icon' => 'check-circle'],
            'cancelled' => ['label' => 'Dibatalkan', 'tone' => 'danger', 'icon' => 'x-circle'],
            default => ['label' => ucfirst($status), 'tone' => 'neutral', 'icon' => 'info'],
        };
    }
}
