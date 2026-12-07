<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Tepi Kebun')</title>
    @include('partials.head')
</head>
<body>

@php
    $authUser = auth()->user();
    $isAdminUser = $authUser?->isAdmin();
@endphp

{{-- Utility bar: jam operasional & kontak --}}
<div class="tk-utility d-none d-md-block">
    <div class="container d-flex justify-content-between align-items-center">
        <span><i class="bi bi-clock"></i> {{ config('tepikebun.hours') }}</span>
        <span class="d-flex gap-4">
            <span><i class="bi bi-telephone"></i> {{ config('tepikebun.phone') }}</span>
            <a href="mailto:{{ config('tepikebun.admin_email') }}"><i class="bi bi-envelope"></i> {{ config('tepikebun.admin_email') }}</a>
        </span>
    </div>
</div>

<nav class="navbar navbar-expand-lg tk-navbar sticky-top">
    <div class="container">
        <a class="navbar-brand tk-brand" href="{{ route('home') }}">
            <span class="mark"><i class="bi bi-flower1"></i></span> Tepi Kebun
        </a>
        <button class="navbar-toggler border-0" type="button" data-bs-toggle="collapse" data-bs-target="#nav" aria-label="Menu">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="nav">
            <ul class="navbar-nav ms-auto align-items-lg-center gap-lg-1">
                <li class="nav-item"><a class="nav-link {{ request()->routeIs('home') ? 'active' : '' }}" href="{{ route('home') }}">Beranda</a></li>
                <li class="nav-item"><a class="nav-link {{ request()->routeIs('products.*') ? 'active' : '' }}" href="{{ route('products.index') }}">Katalog</a></li>
                <li class="nav-item"><a class="nav-link {{ request()->routeIs('about') ? 'active' : '' }}" href="{{ route('about') }}">Tentang</a></li>
                <li class="nav-item"><a class="nav-link {{ request()->routeIs('team') ? 'active' : '' }}" href="{{ route('team') }}">Tim</a></li>
                <li class="nav-item"><a class="nav-link {{ request()->routeIs('contact') ? 'active' : '' }}" href="{{ route('contact') }}">Kontak</a></li>

                @guest
                    <li class="nav-item ms-lg-2 mt-2 mt-lg-0"><a class="btn tk-btn-outline btn-sm" href="{{ route('login') }}">Masuk</a></li>
                    <li class="nav-item ms-lg-1 mt-2 mt-lg-0"><a class="btn tk-btn-orange btn-sm" href="{{ route('orders.create') }}"><i class="bi bi-bag-check"></i> Pesan</a></li>
                @endguest

                @auth
                    @if ($isAdminUser)
                        <li class="nav-item ms-lg-2 mt-2 mt-lg-0"><a class="btn tk-btn-green btn-sm" href="{{ route('admin.dashboard') }}"><i class="bi bi-speedometer2"></i> Dashboard Admin</a></li>
                    @else
                        <li class="nav-item ms-lg-2 mt-2 mt-lg-0"><a class="btn tk-btn-orange btn-sm" href="{{ route('orders.create') }}"><i class="bi bi-bag-check"></i> Pesan</a></li>
                    @endif
                    <li class="nav-item dropdown ms-lg-1 mt-2 mt-lg-0">
                        <a class="nav-link dropdown-toggle d-flex align-items-center gap-2" href="#" data-bs-toggle="dropdown" aria-expanded="false">
                            <span class="tk-userchip">
                                @if ($authUser->avatar_url) <img src="{{ $authUser->avatar_url }}" alt="" onerror="this.remove()"> @endif
                                {{ $authUser->initials }}
                            </span>
                            <span class="d-lg-none d-xl-inline">{{ \Illuminate\Support\Str::limit($authUser->name, 16) }}</span>
                        </a>
                        <ul class="dropdown-menu dropdown-menu-end shadow-sm border-0">
                            <li class="px-3 py-2 small text-muted">Masuk sebagai <strong>{{ $authUser->role_label }}</strong></li>
                            <li><a class="dropdown-item" href="{{ $authUser->homeUrl() }}"><i class="bi bi-grid-1x2 me-2"></i>{{ $isAdminUser ? 'Dashboard Admin' : 'Akun Saya' }}</a></li>
                            @unless ($isAdminUser)
                                <li><a class="dropdown-item" href="{{ route('account.orders.index') }}"><i class="bi bi-receipt me-2"></i>Pesanan Saya</a></li>
                                <li><a class="dropdown-item" href="{{ route('account.profile') }}"><i class="bi bi-person me-2"></i>Profil</a></li>
                            @endunless
                            <li><hr class="dropdown-divider"></li>
                            <li>
                                <form action="{{ route('logout') }}" method="POST">@csrf
                                    <button class="dropdown-item text-danger"><i class="bi bi-box-arrow-right me-2"></i>Keluar</button>
                                </form>
                            </li>
                        </ul>
                    </li>
                @endauth
            </ul>
        </div>
    </div>
</nav>

<main>
    @hasSection('wide')
        <div class="container pt-3">@include('partials.flash')</div>
        @yield('wide')
    @else
        <div class="container py-4 py-lg-5">
            @include('partials.flash')
            @yield('content')
        </div>
    @endif
</main>

<footer class="tk-footer pt-5 pb-4">
    <div class="container">
        <div class="row g-4">
            <div class="col-lg-4">
                <div class="tk-brand mb-3" style="color:#fff !important"><span class="mark" style="background:var(--orange)"><i class="bi bi-flower1"></i></span> Tepi Kebun</div>
                <p class="small mb-3">Pasokan buah segar berkualitas untuk restoran, hotel, katering, dan toko &mdash; langsung dari kebun pilihan, tanpa perantara.</p>
                <a class="tk-social" href="https://instagram.com/{{ config('tepikebun.instagram') }}" target="_blank" rel="noopener" aria-label="Instagram"><i class="bi bi-instagram"></i></a>
                <a class="tk-social" href="{{ \App\Support\WhatsApp::link('Halo Tepi Kebun, saya ingin bertanya.') }}" target="_blank" rel="noopener" aria-label="WhatsApp"><i class="bi bi-whatsapp"></i></a>
            </div>
            <div class="col-6 col-lg-2">
                <h6>Jelajahi</h6>
                <ul class="list-unstyled small mb-0">
                    <li><a href="{{ route('products.index') }}">Katalog Buah</a></li>
                    <li><a href="{{ route('about') }}">Tentang Kami</a></li>
                    <li><a href="{{ route('team') }}">Tim</a></li>
                    <li><a href="{{ route('contact') }}">Kontak &amp; FAQ</a></li>
                </ul>
            </div>
            <div class="col-6 col-lg-2">
                <h6>Akun</h6>
                <ul class="list-unstyled small mb-0">
                    @guest
                        <li><a href="{{ route('login') }}">Masuk</a></li>
                        <li><a href="{{ route('register') }}">Daftar Customer</a></li>
                    @else
                        <li><a href="{{ $authUser->homeUrl() }}">{{ $isAdminUser ? 'Dashboard Admin' : 'Akun Saya' }}</a></li>
                    @endguest
                    @if (! $isAdminUser)
                        <li><a href="{{ route('orders.create') }}">Form Pemesanan</a></li>
                    @endif
                </ul>
            </div>
            <div class="col-lg-4">
                <h6>Hubungi Kami</h6>
                <ul class="list-unstyled small mb-3">
                    <li class="mb-1"><i class="bi bi-geo-alt"></i> {{ config('tepikebun.address') }}</li>
                    <li class="mb-1"><i class="bi bi-clock"></i> {{ config('tepikebun.hours') }}</li>
                    <li class="mb-1"><i class="bi bi-telephone"></i> {{ config('tepikebun.phone') }}</li>
                    <li><i class="bi bi-envelope"></i> {{ config('tepikebun.admin_email') }}</li>
                </ul>
                <a href="{{ route('contact') }}" class="btn tk-btn-orange btn-sm">Hubungi Kami</a>
            </div>
        </div>
        <hr class="border-secondary my-4">
        <div class="small text-center">&copy; {{ date('Y') }} Tepi Kebun. All rights reserved.</div>
    </div>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
@stack('scripts')
</body>
</html>
