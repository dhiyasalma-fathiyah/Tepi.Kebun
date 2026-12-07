@extends('layouts.app')

@section('title', 'Akses Ditolak')

@section('content')
<div class="text-center py-5">
    <div class="display-1 text-warning"><i class="bi bi-shield-lock"></i></div>
    <h2 class="tk-title">Akses Ditolak</h2>
    <p class="text-muted mb-4">{{ $exception->getMessage() ?: 'Anda tidak memiliki izin untuk membuka halaman ini.' }}</p>
    @auth
        <a href="{{ auth()->user()->homeUrl() }}" class="btn tk-btn-green">Ke {{ auth()->user()->isAdmin() ? 'Dashboard Admin' : 'Akun Saya' }}</a>
    @else
        <a href="{{ route('login') }}" class="btn tk-btn-green">Masuk</a>
    @endauth
    <a href="{{ route('home') }}" class="btn tk-btn-outline ms-1">Beranda</a>
</div>
@endsection
