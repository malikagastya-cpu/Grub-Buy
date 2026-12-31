<?php

namespace App\Http\Controllers;

use App\Models\Payment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Symfony\Component\HttpFoundation\Response;

/**
 * Penyajian media unggahan publik dan bukti pembayaran privat dengan otorisasi server.
 */
class MediaController extends Controller
{
    public function publicFile(string $path): Response
    {
        $normalized = str_replace('\\', '/', $path);
        if (str_contains($normalized, '..')) {
            abort(404);
        }

        if (! Storage::disk('public')->exists($normalized)) {
            abort(404);
        }

        return Storage::disk('public')->response($normalized);
    }

    /**
     * Hanya pembeli pemilik pesanan dan admin yang boleh membuka berkas bukti pembayaran.
     * Penjual toko maupun pembeli lain ditolak di server (403).
     */
    public function paymentProof(Request $request, Payment $payment): Response
    {
        $user = $request->user();
        $order = $payment->order;

        if (! $user || (! $user->isAdmin() && $order?->user_id !== $user->id)) {
            abort(403, 'Anda tidak memiliki izin untuk melihat bukti pembayaran privat ini.');
        }

        if (! Storage::disk('local')->exists($payment->proof_path)) {
            abort(404, 'Berkas bukti pembayaran tidak ditemukan.');
        }

        return Storage::disk('local')->response($payment->proof_path);
    }
}
