@extends('layouts.auth')

@section('title', 'Daftar')

@section('form')
    <h2 class="tk-title mt-3 mb-1">Buat Akun Customer</h2>
    <p class="text-muted">Daftar untuk memesan buah, memantau status pesanan, dan mengunggah bukti pembayaran.</p>

    @include('partials.flash', ['hideErrorSummary' => true])

    <form action="{{ route('register.store') }}" method="POST" novalidate>
        @csrf
        <div class="mb-3">
            <label for="name" class="form-label">Nama lengkap</label>
            <input type="text" id="name" name="name" value="{{ old('name') }}" autofocus autocomplete="name"
                   class="form-control @error('name') is-invalid @enderror">
            @error('name') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>
        <div class="mb-3">
            <label for="email" class="form-label">Email</label>
            <input type="email" id="email" name="email" value="{{ old('email') }}" autocomplete="username"
                   class="form-control @error('email') is-invalid @enderror">
            @error('email') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>
        <div class="row g-3 mb-3">
            <div class="col-sm-6">
                <label for="phone" class="form-label">Telepon / WhatsApp <span class="text-muted fw-normal">(opsional)</span></label>
                <input type="tel" id="phone" name="phone" value="{{ old('phone') }}" placeholder="081234567890"
                       class="form-control @error('phone') is-invalid @enderror">
                @error('phone') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>
            <div class="col-sm-6">
                <label for="company" class="form-label">Nama bisnis <span class="text-muted fw-normal">(opsional)</span></label>
                <input type="text" id="company" name="company" value="{{ old('company') }}"
                       class="form-control @error('company') is-invalid @enderror">
                @error('company') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>
        </div>
        <div class="row g-3 mb-4">
            <div class="col-sm-6">
                <label for="password" class="form-label">Kata sandi</label>
                <input type="password" id="password" name="password" autocomplete="new-password"
                       class="form-control @error('password') is-invalid @enderror">
                @error('password') <div class="invalid-feedback">{{ $message }}</div> @enderror
                <div class="form-text">Minimal 8 karakter.</div>
            </div>
            <div class="col-sm-6">
                <label for="password_confirmation" class="form-label">Ulangi kata sandi</label>
                <input type="password" id="password_confirmation" name="password_confirmation" autocomplete="new-password" class="form-control">
            </div>
        </div>
        <button class="btn tk-btn-orange w-100 py-2">Daftar &amp; Masuk</button>
    </form>

    <p class="text-center small mt-4 mb-0">Sudah punya akun? <a href="{{ route('login') }}" class="fw-bold">Masuk</a></p>
@endsection
