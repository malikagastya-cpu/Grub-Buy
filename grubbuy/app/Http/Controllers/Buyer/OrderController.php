<?php

namespace App\Http\Controllers\Buyer;

use App\Http\Controllers\Controller;
use App\Models\BuyGroup;
use App\Models\Order;
use App\Services\PricingService;
use DomainException;
use Illuminate\Auth\Access\AuthorizationException;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\View\View;

/**
 * Modul Yusuf: Pesanan Saya, F12 Gabung/Ubah, F13 Batal, F14 Pembayaran, F15 Konfirmasi Diterima.
 */
class OrderController extends Controller
{
    public function index(Request $request): View
    {
        $filter = (string) $request->query('status', 'all');

        $query = Order::query()
            ->with(['buyGroup.product.category', 'latestPayment'])
            ->where('user_id', $request->user()->id)
            ->latest();

        if ($filter === 'paid_processing') {
            $query->whereIn('status', ['paid', 'processing']);
        } elseif (in_array($filter, ['joined', 'awaiting_payment', 'payment_review', 'shipped', 'completed', 'cancelled', 'expired'], true)) {
            $query->where('status', $filter);
        }

        $orders = $query->paginate(10)->withQueryString();

        return view('buyer.orders.index', compact('orders', 'filter'));
    }

    public function show(Request $request, Order $order, PricingService $pricing): View
    {
        if ($order->user_id !== $request->user()->id) {
            abort(403, 'Anda tidak berhak membuka pesanan pengguna lain.');
        }

        $order->load(['buyGroup.product.category', 'buyGroup.discountTiers', 'buyGroup.activeOrders', 'payments.reviewer', 'events.actor']);

        $groupSummary = $pricing->summarizeGroup($order->buyGroup, $order);

        return view('buyer.orders.show', compact('order', 'groupSummary'));
    }

    private function resolveTransactionService(): ?object
    {
        $serviceClass = 'App\\Services\\GroupTransactionService';

        return class_exists($serviceClass) ? app($serviceClass) : null;
    }

    /**
     * F12 Gabung grup atau ubah jumlah unit sebelum periode berakhir.
     */
    public function joinOrUpdate(Request $request, BuyGroup $buyGroup): RedirectResponse
    {
        $validated = $request->validate([
            'quantity' => ['required', 'integer', 'min:1'],
            'recipient_name' => ['required', 'string', 'max:120'],
            'recipient_phone' => ['required', 'string', 'max:30'],
            'shipping_address' => ['required', 'string', 'max:500'],
        ], [
            'quantity.required' => 'Jumlah unit wajib diisi.',
            'quantity.integer' => 'Jumlah unit harus berupa bilangan bulat.',
            'quantity.min' => 'Jumlah pemesanan minimal 1 unit.',
            'recipient_name.required' => 'Nama penerima wajib diisi.',
            'recipient_phone.required' => 'Nomor telepon penerima wajib diisi.',
            'shipping_address.required' => 'Alamat pengiriman wajib diisi.',
        ]);

        $txService = $this->resolveTransactionService();
        if (! $txService) {
            return back()->withInput()->with('info', 'Layanan transaksi grup (GroupTransactionService) belum tersedia pada tahap ini.');
        }

        try {
            $order = $txService->joinOrUpdateOrder($request->user(), $buyGroup->id, $validated);
        } catch (AuthorizationException $e) {
            abort(403, $e->getMessage());
        } catch (DomainException $e) {
            return back()->withInput()->with('error', $e->getMessage());
        }

        return redirect()->route('buyer.orders.show', $order)
            ->with('success', 'Pesanan grup berhasil disimpan. Pembayaran baru akan dibuka setelah periode grup ditutup.');
    }

    /**
     * F13 Konfirmasi pembatalan pesanan selagi grup masih terbuka.
     */
    public function cancel(Request $request, Order $order): RedirectResponse
    {
        $txService = $this->resolveTransactionService();
        if (! $txService) {
            if ($order->user_id !== $request->user()->id) {
                abort(403);
            }

            return back()->with('info', 'Layanan pembatalan pesanan (GroupTransactionService) belum tersedia pada tahap ini.');
        }

        try {
            $txService->cancelOrder($request->user(), $order->id);
        } catch (AuthorizationException $e) {
            abort(403, $e->getMessage());
        } catch (DomainException $e) {
            return back()->with('error', $e->getMessage());
        }

        return redirect()->route('buyer.orders.show', $order)
            ->with('success', 'Keikutsertaan grup berhasil dibatalkan dan cadangan stok telah dilepaskan.');
    }

    /**
     * Halaman F14 Pembayaran & Unggah Bukti.
     */
    public function paymentForm(Request $request, Order $order): View|RedirectResponse
    {
        if ($order->user_id !== $request->user()->id) {
            abort(403);
        }

        $order->load(['buyGroup.product.category', 'payments']);

        if ($order->status === 'joined' || $order->buyGroup?->status !== 'closed') {
            return redirect()->route('buyer.orders.show', $order)
                ->with('error', 'Pembayaran belum dibuka karena periode grup belum berakhir.');
        }

        return view('buyer.orders.payment', compact('order'));
    }

    /**
     * Proses simpan F14 Unggah / Perbaikan Bukti Pembayaran Privat.
     */
    public function submitPayment(Request $request, Order $order): RedirectResponse
    {
        if ($order->user_id !== $request->user()->id) {
            abort(403);
        }

        $validated = $request->validate([
            'submitted_amount' => ['required', 'integer', 'min:1'],
            'sender_note' => ['nullable', 'string', 'max:160'],
            'proof_file' => ['required', 'file', 'mimes:jpg,jpeg,png', 'mimetypes:image/jpeg,image/png', 'max:2048'],
        ], [
            'submitted_amount.required' => 'Nominal yang dibayarkan wajib diisi.',
            'submitted_amount.integer' => 'Nominal pembayaran harus berupa angka rupiah bulat.',
            'proof_file.required' => 'Berkas foto bukti pembayaran wajib dipilih.',
            'proof_file.mimes' => 'Bukti pembayaran hanya menerima berkas JPG atau PNG.',
            'proof_file.mimetypes' => 'Isi berkas harus berupa gambar JPG atau PNG yang sah.',
            'proof_file.max' => 'Ukuran berkas bukti pembayaran maksimal 2 MB.',
        ]);

        $txService = $this->resolveTransactionService();
        if (! $txService) {
            return back()
                ->withInput($request->except('proof_file'))
                ->with('info', 'Layanan penyimpanan bukti pembayaran (GroupTransactionService) belum tersedia pada tahap ini.');
        }

        $file = $request->file('proof_file');
        $ext = strtolower($file->extension() ?: 'jpg');
        if (! in_array($ext, ['jpg', 'jpeg', 'png'], true)) {
            $ext = 'jpg';
        }

        $randomName = 'payment-proofs/' . Str::uuid() . '.' . $ext;
        $file->storeAs('', $randomName, 'local');

        try {
            $txService->submitPaymentProof(
                buyer: $request->user(),
                orderId: $order->id,
                submittedAmount: (int) $validated['submitted_amount'],
                privateProofPath: $randomName,
                senderNote: $validated['sender_note'] ?? null
            );
        } catch (AuthorizationException $e) {
            \Illuminate\Support\Facades\Storage::disk('local')->delete($randomName);
            abort(403, $e->getMessage());
        } catch (DomainException $e) {
            \Illuminate\Support\Facades\Storage::disk('local')->delete($randomName);

            return back()
                ->withInput($request->except('proof_file'))
                ->with('error', $e->getMessage());
        }

        return redirect()->route('buyer.orders.show', $order)
            ->with('success', 'Bukti pembayaran berhasil dikirim dan sedang menunggu pemeriksaan admin.');
    }

    /**
     * F15 Konfirmasi penerimaan barang setelah dikirim penjual.
     */
    public function confirmReceived(Request $request, Order $order): RedirectResponse
    {
        $txService = $this->resolveTransactionService();
        if (! $txService) {
            if ($order->user_id !== $request->user()->id) {
                abort(403);
            }

            return back()->with('info', 'Layanan konfirmasi penerimaan (GroupTransactionService) belum tersedia pada tahap ini.');
        }

        try {
            $txService->confirmOrderReceived($request->user(), $order->id);
        } catch (AuthorizationException $e) {
            abort(403, $e->getMessage());
        } catch (DomainException $e) {
            return back()->with('error', $e->getMessage());
        }

        return redirect()->route('buyer.orders.show', $order)
            ->with('success', 'Terima kasih! Pesanan telah dikonfirmasi diterima dan transaksi selesai.');
    }
}
