@extends('layouts.account')

@section('title', 'Profil - Tepi Kebun')

@section('account')
<h2 class="tk-title mb-0">Profil &amp; Keamanan</h2>
<div class="tk-title-underline"></div>

<form action="{{ route('account.profile.update') }}" method="POST" enctype="multipart/form-data" class="tk-form-card mb-4" novalidate>
    @csrf @method('PUT')
    <h5><i class="bi bi-person-badge text-success"></i> Data Diri</h5>

    <div class="d-flex align-items-center gap-3 mb-4">
        <div class="tk-avatar m-0" id="avatarPreview">
            @if ($user->avatar_url) <img src="{{ $user->avatar_url }}" alt="Foto profil" onerror="this.remove()"> @endif
            {{ $user->initials }}
        </div>
        <div class="flex-grow-1">
            <label for="avatar" class="form-label mb-1">Foto profil</label>
            <input type="file" name="avatar" id="avatar" accept="image/jpeg,image/png,image/webp"
                   class="form-control @error('avatar') is-invalid @enderror">
            @error('avatar') <div class="invalid-feedback">{{ $message }}</div> @enderror
            <div class="form-text">JPG, PNG, atau WebP. Maks. 2 MB, minimal 100x100 piksel.</div>
            @if ($user->avatar)
                <div class="form-check mt-1">
                    <input class="form-check-input" type="checkbox" name="remove_avatar" id="remove_avatar" value="1">
                    <label class="form-check-label small" for="remove_avatar">Hapus foto saat ini</label>
                </div>
            @endif
        </div>
    </div>

    <div class="row g-3">
        <div class="col-md-6">
            <label for="name" class="form-label">Nama lengkap</label>
            <input type="text" id="name" name="name" value="{{ old('name', $user->name) }}" class="form-control @error('name') is-invalid @enderror">
            @error('name') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>
        <div class="col-md-6">
            <label for="email" class="form-label">Email</label>
            <input type="email" id="email" name="email" value="{{ old('email', $user->email) }}" class="form-control @error('email') is-invalid @enderror">
            @error('email') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>
        <div class="col-md-6">
            <label for="phone" class="form-label">Telepon / WhatsApp</label>
            <input type="tel" id="phone" name="phone" value="{{ old('phone', $user->phone) }}" class="form-control @error('phone') is-invalid @enderror">
            @error('phone') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>
        <div class="col-md-6">
            <label for="company" class="form-label">Nama bisnis</label>
            <input type="text" id="company" name="company" value="{{ old('company', $user->company) }}" class="form-control @error('company') is-invalid @enderror">
            @error('company') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>
        <div class="col-12">
            <label for="address" class="form-label">Alamat pengiriman utama</label>
            <textarea id="address" name="address" rows="2" class="form-control @error('address') is-invalid @enderror">{{ old('address', $user->address) }}</textarea>
            @error('address') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>
        <div class="col-md-7">
            <label for="city" class="form-label">Kota / Kabupaten</label>
            <input type="text" id="city" name="city" value="{{ old('city', $user->city) }}" class="form-control @error('city') is-invalid @enderror">
            @error('city') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>
        <div class="col-md-5">
            <label for="postal_code" class="form-label">Kode pos</label>
            <input type="text" id="postal_code" name="postal_code" value="{{ old('postal_code', $user->postal_code) }}" maxlength="5" inputmode="numeric"
                   class="form-control @error('postal_code') is-invalid @enderror">
            @error('postal_code') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>
    </div>
    <button class="btn tk-btn-green mt-4"><i class="bi bi-check2"></i> Simpan Profil</button>
</form>

<form action="{{ route('account.profile.password') }}" method="POST" class="tk-form-card" novalidate>
    @csrf @method('PUT')
    <h5><i class="bi bi-shield-lock text-success"></i> Ganti Kata Sandi</h5>
    <div class="row g-3">
        <div class="col-12">
            <label for="current_password" class="form-label">Kata sandi saat ini</label>
            <input type="password" id="current_password" name="current_password" autocomplete="current-password" class="form-control @error('current_password') is-invalid @enderror">
            @error('current_password') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>
        <div class="col-md-6">
            <label for="new_password" class="form-label">Kata sandi baru</label>
            <input type="password" id="new_password" name="password" autocomplete="new-password" class="form-control @error('password') is-invalid @enderror">
            @error('password') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>
        <div class="col-md-6">
            <label for="password_confirmation" class="form-label">Ulangi kata sandi baru</label>
            <input type="password" id="password_confirmation" name="password_confirmation" autocomplete="new-password" class="form-control">
        </div>
    </div>
    <button class="btn tk-btn-outline mt-4">Perbarui Kata Sandi</button>
</form>
@endsection

@push('scripts')
<script>
document.getElementById('avatar').addEventListener('change', function () {
    const file = this.files[0];
    if (!file) return;
    const box = document.getElementById('avatarPreview');
    let img = box.querySelector('img');
    if (!img) { img = document.createElement('img'); box.prepend(img); }
    img.src = URL.createObjectURL(file);
});
</script>
@endpush
