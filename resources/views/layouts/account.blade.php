@extends('layouts.app')

{{-- Kerangka halaman Akun Customer: sidebar profil + navigasi, konten di @section('account') --}}
@section('content')
@php $me = auth()->user(); @endphp
<div class="row g-4">
    <aside class="col-lg-3">
        <div class="tk-form-card text-center mb-3">
            <div class="tk-avatar mb-2">
                @if ($me->avatar_url) <img src="{{ $me->avatar_url }}" alt="Foto {{ $me->name }}" onerror="this.remove()"> @endif
                {{ $me->initials }}
            </div>
            <div class="fw-bold">{{ $me->name }}</div>
            <div class="small text-muted">{{ $me->company ?: $me->email }}</div>
            <span class="tk-badge tk-badge-a mt-2">Customer</span>
        </div>
        <nav class="tk-account-nav">
            <a class="{{ request()->routeIs('account.dashboard') ? 'active' : '' }}" href="{{ route('account.dashboard') }}"><i class="bi bi-grid-1x2"></i> Ringkasan</a>
            <a class="{{ request()->routeIs('account.orders.*') ? 'active' : '' }}" href="{{ route('account.orders.index') }}"><i class="bi bi-receipt"></i> Pesanan Saya</a>
            <a class="{{ request()->routeIs('orders.create') ? 'active' : '' }}" href="{{ route('orders.create') }}"><i class="bi bi-bag-plus"></i> Buat Pesanan</a>
            <a class="{{ request()->routeIs('account.profile') ? 'active' : '' }}" href="{{ route('account.profile') }}"><i class="bi bi-person-gear"></i> Profil &amp; Keamanan</a>
        </nav>
    </aside>
    <div class="col-lg-9">
        @yield('account')
    </div>
</div>
@endsection
