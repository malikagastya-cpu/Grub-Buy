<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

/**
 * Modul Yusuf: Pengelolaan profil serta status akun pengguna oleh admin.
 */
class UserController extends Controller
{
    public function index(Request $request): View
    {
        $q = trim((string) $request->query('q', ''));
        $status = (string) $request->query('status', 'all');

        $query = User::query()->withCount('orders')->latest();

        if ($q !== '') {
            $query->where(function ($sub) use ($q) {
                $sub->where('name', 'like', "%{$q}%")->orWhere('email', 'like', "%{$q}%");
            });
        }

        if (in_array($status, ['active', 'inactive'], true)) {
            $query->where('status', $status);
        }

        $users = $query->paginate(12)->withQueryString();

        return view('admin.users.index', compact('users', 'q', 'status'));
    }

    public function show(User $user): View
    {
        $user->load(['orders' => fn ($q) => $q->latest()->limit(10)]);

        return view('admin.users.show', compact('user'));
    }

    public function updateProfile(Request $request, User $user): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'email' => ['required', 'email', 'max:150', Rule::unique('users', 'email')->ignore($user->id)],
            'phone' => ['nullable', 'string', 'max:30'],
            'address' => ['nullable', 'string', 'max:500'],
        ]);

        $user->update([
            'name' => trim($validated['name']),
            'email' => strtolower(trim($validated['email'])),
            'phone' => $validated['phone'] ? trim($validated['phone']) : null,
            'address' => $validated['address'] ? trim($validated['address']) : null,
        ]);

        return back()->with('success', 'Data profil pengguna berhasil diperbarui.');
    }

    public function updateStatus(Request $request, User $user): RedirectResponse
    {
        $admin = $request->user();

        if ($user->id === $admin->id) {
            return back()->with('error', 'Admin tidak diperbolehkan menonaktifkan akunnya sendiri.');
        }

        $targetStatus = $request->input('status') === 'active' ? 'active' : 'inactive';

        if ($targetStatus === 'inactive') {
            $validated = $request->validate([
                'deactivation_reason' => ['required', 'string', 'max:500'],
            ], [
                'deactivation_reason.required' => 'Alasan penonaktifan akun wajib dicatat.',
            ]);

            if ($user->isAdmin() && User::query()->where('role', 'admin')->where('status', 'active')->count() <= 1) {
                return back()->with('error', 'Tidak dapat menonaktifkan satu-satunya admin aktif.');
            }

            $hasUnfinishedOrders = Order::query()
                ->where('user_id', $user->id)
                ->whereIn('status', ['joined', 'awaiting_payment', 'payment_review', 'paid', 'processing', 'shipped'])
                ->exists();

            if ($hasUnfinishedOrders) {
                return back()->with('error', 'Pengguna ini masih memiliki pesanan aktif yang belum selesai sehingga tidak boleh diputus.');
            }

            $user->update([
                'status' => 'inactive',
                'deactivation_reason' => trim($validated['deactivation_reason']),
            ]);

            return back()->with('success', 'Akun pengguna berhasil dinonaktifkan beserta catatan alasannya.');
        }

        $user->update([
            'status' => 'active',
            'deactivation_reason' => null,
        ]);

        return back()->with('success', 'Akun pengguna berhasil diaktifkan kembali.');
    }
}
