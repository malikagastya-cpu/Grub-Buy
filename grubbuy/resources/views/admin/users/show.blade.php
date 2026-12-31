@extends('layouts.admin')
@section('title', 'Kelola Pengguna — Admin GroupBuy')
@section('page_title', 'Kelola Akun Pengguna')
@section('page_subtitle', $user->name . ' (' . $user->email . ')')

@section('content')
<div class="mb-3">
    <a href="{{ route('admin.users.index') }}" class="gb-btn gb-btn-outline gb-btn-xs">
        <x-icon name="arrow-left" :size="14" />
        <span>Kembali ke Daftar Pengguna</span>
    </a>
</div>

<div class="gb-detail-grid">
    <section class="gb-card gb-card-pad">
        <h2 class="gb-section-title mb-3">Data Profil Pengguna</h2>
        <form method="POST" action="{{ route('admin.users.update', $user) }}">
            @csrf
            @method('PUT')

            <div class="gb-form-grid">
                <div class="gb-field">
                    <label for="admUserName" class="gb-label">Nama Lengkap</label>
                    <input id="admUserName" type="text" name="name" value="{{ old('name', $user->name) }}" required class="gb-input @error('name') is-invalid @enderror">
                    @error('name') <span class="gb-error-msg">{{ $message }}</span> @enderror
                </div>
                <div class="gb-field">
                    <label for="admUserEmail" class="gb-label">Email</label>
                    <input id="admUserEmail" type="email" name="email" value="{{ old('email', $user->email) }}" required class="gb-input @error('email') is-invalid @enderror">
                    @error('email') <span class="gb-error-msg">{{ $message }}</span> @enderror
                </div>
            </div>

            <div class="gb-field">
                <label for="admUserPhone" class="gb-label">Nomor Kontak</label>
                <input id="admUserPhone" type="text" name="phone" value="{{ old('phone', $user->phone) }}" class="gb-input">
            </div>

            <div class="gb-field">
                <label for="admUserAddr" class="gb-label">Alamat Profil</label>
                <textarea id="admUserAddr" name="address" class="gb-textarea">{{ old('address', $user->address) }}</textarea>
            </div>

            <button type="submit" class="gb-btn gb-btn-primary">Simpan Perubahan Profil</button>
        </form>
    </section>

    <aside style="display: flex; flex-direction: column; gap: 16px;">
        <section class="gb-card gb-card-pad">
            <div class="flex justify-between items-center mb-3">
                <h2 class="gb-section-title">Status Akun</h2>
                @if($user->isActive())
                    <x-status-badge type="custom" label="Aktif" tone="success" icon="check-circle" />
                @else
                    <x-status-badge type="custom" label="Nonaktif" tone="danger" icon="slash" />
                @endif
            </div>

            @if($user->id === auth()->id())
                <div class="gb-guide-note">
                    <x-icon name="shield-check" :size="18" />
                    <div>Anda sedang menggunakan akun admin ini. Admin tidak dapat menonaktifkan dirinya sendiri.</div>
                </div>
            @elseif($user->isActive())
                <form method="POST" action="{{ route('admin.users.status', $user) }}"
                      data-confirm="Nonaktifkan akun {{ $user->name }}?">
                    @csrf
                    @method('PATCH')
                    <input type="hidden" name="status" value="inactive">

                    <div class="gb-field">
                        <label for="deactReason" class="gb-label">Alasan Penonaktifan (Wajib)</label>
                        <textarea id="deactReason" name="deactivation_reason" required
                                  class="gb-textarea @error('deactivation_reason') is-invalid @enderror"
                                  placeholder="Catat alasan penonaktifan akun">{{ old('deactivation_reason') }}</textarea>
                        @error('deactivation_reason') <span class="gb-error-msg">{{ $message }}</span> @enderror
                    </div>

                    <button type="submit" class="gb-btn gb-btn-danger w-full">Nonaktifkan Akun</button>
                </form>
            @else
                @if($user->deactivation_reason)
                    <div class="gb-alert gb-alert-danger">
                        <div><strong>Alasan penonaktifan:</strong> {{ $user->deactivation_reason }}</div>
                    </div>
                @endif
                <form method="POST" action="{{ route('admin.users.status', $user) }}">
                    @csrf
                    @method('PATCH')
                    <input type="hidden" name="status" value="active">
                    <button type="submit" class="gb-btn gb-btn-success w-full">Aktifkan Kembali Akun</button>
                </form>
            @endif
        </section>
    </aside>
</div>
@endsection
