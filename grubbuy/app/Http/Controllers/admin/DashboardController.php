<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\BuyGroup;
use App\Models\Order;
use App\Models\Payment;
use App\Models\Product;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        $kpis = [
            'total_users' => User::query()->where('role', 'user')->count(),
            'active_products' => Product::query()->where('status', 'active')->count(),
            'active_groups' => BuyGroup::query()->where('status', 'active')->count(),
            'paid_orders' => Order::query()
                ->whereNotNull('paid_at')
                ->whereIn('status', ['paid', 'processing', 'shipped', 'completed'])
                ->count(),
            'paid_omzet' => (int) Order::query()
                ->whereNotNull('paid_at')
                ->whereIn('status', ['paid', 'processing', 'shipped', 'completed'])
                ->sum('total_amount'),
        ];

        $pendingPayments = Payment::query()
            ->with(['order.user', 'order.buyGroup.product.category'])
            ->where('status', 'pending')
            ->orderBy('created_at')
            ->limit(5)
            ->get();

        $pendingPaymentsTotal = Payment::query()->where('status', 'pending')->count();

        $ordersToShip = Order::query()
            ->with(['user', 'buyGroup.product'])
            ->whereIn('status', ['paid', 'processing'])
            ->orderBy('paid_at')
            ->limit(5)
            ->get();

        $ordersToShipTotal = Order::query()->whereIn('status', ['paid', 'processing'])->count();

        $recentOrders = Order::query()
            ->with(['user', 'latestPayment', 'buyGroup.product.category'])
            ->latest()
            ->limit(8)
            ->get();

        return view('admin.dashboard', compact(
            'kpis',
            'pendingPayments',
            'pendingPaymentsTotal',
            'ordersToShip',
            'ordersToShipTotal',
            'recentOrders'
        ));
    }

    public function syncGroups(): RedirectResponse
    {
        $serviceClass = 'App\\Services\\GroupTransactionService';
        if (! class_exists($serviceClass)) {
            return back()->with('info', 'Fitur sinkronisasi grup otomatis belum tersedia pada tahap ini.');
        }

        $res = app($serviceClass)->syncDueState();

        return back()->with(
            'success',
            "Sinkronisasi selesai: {$res['activated_groups']} grup diaktifkan, {$res['closed_groups']} grup ditutup, {$res['expired_orders']} tagihan kedaluwarsa."
        );
    }
}
