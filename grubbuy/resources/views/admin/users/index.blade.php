@extends('layouts.admin')
@section('title', 'Manajemen Pengguna — Admin GroupBuy')
@section('page_title', 'Manajemen Pengguna')
@section('page_subtitle', 'Kelola profil akun, status aktif, dan riwayat partisipasi pembeli')

@section('content')
<div class="gb-card">
    <div class="gb-card-header">
        <form method="GET" action="{{ route('admin.users.index') }}" class="flex gap-2 flex-wrap">
            <input type="search" name="q" value="{{ $q }}" class="gb-input" style="min-height:38px;width:250px;" placeholder="Cari nama atau email...">
            <select name="status" class="gb-select" style="min-height:38px;width:180px;">
                <option value="all" @selected($status === 'all')>Semua Status</option>
                <option value="active" @selected($status === 'active')>Aktif</option>
                <option value="inactive" @selected($status === 'inactive')>Nonaktif</option>
            </select>
            <button type="submit" class="gb-btn gb-btn-primary gb-btn-sm">Cari</button>
        </form>
    </div>

    <div class="gb-table-wrap">
        <table class="gb-table">
            <thead>
                <tr>
                    <th>Nama &amp; Email</th>
                    <th>Kontak</th>
                    <th>Peran</th>
                    <th class="num-right">Pesanan</th>
                    <th>Status Akun</th>
                    <th class="num-right">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($users as $u)
                    <tr>
                        <td>
                            <div style="font-weight: 700;">{{ $u->name }}</div>
                            <div class="gb-label-sm" style="font-size: 0.76rem;">{{ $u->email }}</div>
                        </td>
                        <td>{{ $u->phone ?: '-' }}</td>
                        <td>
                            @if($u->isAdmin())
                                <x-status-badge type="custom" label="Admin" tone="primary" icon="shield-check" />
                            @else
                                <x-status-badge type="custom" label="Pembeli" tone="neutral" icon="user" />
                            @endif
                        </td>
                        <td class="num-right">{{ $u->orders_count }}</td>
                        <td>
                            @if($u->isActive())
                                <x-status-badge type="custom" label="Aktif" tone="success" icon="check-circle" />
                            @else
                                <x-status-badge type="custom" label="Nonaktif" tone="danger" icon="slash" />
                            @endif
                        </td>
                        <td class="num-right">
                            <a href="{{ route('admin.users.show', $u) }}" class="gb-btn gb-btn-outline gb-btn-xs">Kelola</a>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="gb-empty">Tidak ada pengguna ditemukan.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <x-pagination :paginator="$users" />
</div>
@endsection
