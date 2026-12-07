@extends('layouts.auth')

@section('title', 'Masuk')

@section('form')
    <h2 class="tk-title mt-3 mb-1">Masuk ke Akun Anda</h2>
    <p class="text-muted">Admin maupun customer masuk lewat halaman ini. Sistem otomatis mengenali peran akun Anda.</p>

    @if (str_contains((string) session('url.intended'), '/pesan'))
        <div class="alert alert-info small"><i class="bi bi-info-circle"></i> Silakan masuk atau daftar terlebih dahulu untuk membuat pesanan.</div>
    @endif

    @include('partials.flash', ['hideErrorSummary' => true])

    <form action="{{ route('login.attempt') }}" method="POST" novalidate>
        @csrf
        <div class="mb-3">
            <label for="email" class="form-label">Email</label>
            <input type="email" id="email" name="email" value="{{ old('email') }}" autofocus autocomplete="username"
                   class="form-control @error('email') is-invalid @enderror" placeholder="nama@email.com">
            @error('email') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>
        <div class="mb-3">
            <label for="password" class="form-label">Kata sandi</label>
            <input type="password" id="password" name="password" autocomplete="current-password"
                   class="form-control @error('password') is-invalid @enderror">
            @error('password') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>
        <div class="form-check mb-3">
            <input class="form-check-input" type="checkbox" name="remember" id="remember" value="1">
            <label class="form-check-label" for="remember">Ingat saya</label>
        </div>
        <button class="btn tk-btn-green w-100 py-2">Masuk</button>
    </form>

    <p class="text-center small mt-4 mb-0">Belum punya akun? <a href="{{ route('register') }}" class="fw-bold">Daftar sebagai customer</a></p>

    @if (app()->environment('local'))
        <div class="tk-demo mt-4">
            <div class="fw-bold mb-1"><i class="bi bi-key"></i> Akun demo (hanya tampil di lokal)</div>
            <div>Admin: <code>{{ config('tepikebun.admin_email') }}</code></div>
            <div>Customer: <code>customer@tepikebun.test</code></div>
            <div>Kata sandi: <code>password123</code></div>
        </div>
    @endif
@endsection
