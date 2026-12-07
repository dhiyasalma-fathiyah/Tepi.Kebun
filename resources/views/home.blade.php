@extends('layouts.app')

@section('title', 'Tepi Kebun - Pasokan Buah Segar untuk Bisnis Anda')

@section('wide')
@php $isAdminUser = auth()->user()?->isAdmin(); @endphp

{{-- ===== HERO ===== --}}
<section class="tk-hero-full">
    <div class="container">
        <div class="row align-items-center g-5">
            <div class="col-lg-7">
                <span class="tk-eyebrow">Langsung dari kebun</span>
                <h1 class="mb-3">Pasokan Buah Segar untuk Dapur &amp; Bisnis Anda</h1>
                <p class="lead mb-4">Restoran, hotel, katering, dan toko buah &mdash; pesan buah berkualitas dengan grade jelas, harga transparan, dan pengiriman terjadwal tanpa perantara.</p>
                <div class="d-flex flex-wrap gap-2">
                    @if ($isAdminUser)
                        <a href="{{ route('admin.dashboard') }}" class="btn tk-btn-orange btn-lg"><i class="bi bi-speedometer2"></i> Buka Dashboard</a>
                    @else
                        <a href="{{ route('orders.create') }}" class="btn tk-btn-orange btn-lg"><i class="bi bi-bag-check"></i> Pesan Sekarang</a>
                    @endif
                    <a href="{{ route('products.index') }}" class="btn tk-btn-light btn-lg">Lihat Katalog</a>
                </div>
            </div>
            <div class="col-lg-5 d-none d-lg-block">
                <div class="tk-hero-fruits">
                    @foreach ($featured->take(4) as $p)
                        <div class="f">{{ $p->category->icon }}<small>{{ $p->product_name }}</small></div>
                    @endforeach
                </div>
            </div>
        </div>
    </div>
</section>

{{-- ===== ANGKA ===== --}}
<section class="tk-statband">
    <div class="container">
        <div class="row text-center g-3">
            <div class="col-4"><div class="n">{{ $stats['varieties'] }}+</div><div class="l">Varietas buah</div></div>
            <div class="col-4"><div class="n">{{ number_format($stats['totalStock'], 0, ',', '.') }}</div><div class="l">Box siap kirim</div></div>
            <div class="col-4"><div class="n">{{ $stats['gradeA'] }}</div><div class="l">Produk Grade A</div></div>
        </div>
    </div>
</section>

{{-- ===== LAYANAN ===== --}}
<section class="tk-section">
    <div class="container">
        <div class="text-center mb-4">
            <span class="tk-eyebrow dark">Layanan</span>
            <h2 class="tk-title">Solusi Pasokan untuk Setiap Kebutuhan</h2>
            <div class="tk-title-underline"></div>
        </div>
        <div class="row g-3">
            @foreach ([
                ['bi-cup-straw', 'Restoran & Kafe', 'Buah segar untuk menu, jus, dan hidangan penutup dengan pasokan rutin.'],
                ['bi-building', 'Hotel & Katering', 'Volume besar, kualitas seragam, dan jadwal kirim yang bisa diandalkan.'],
                ['bi-shop', 'Supermarket & Toko Buah', 'Grade A siap pajang dengan tingkat kematangan terukur.'],
                ['bi-truck', 'Pengiriman Terjadwal', 'Pilih tanggal kirim sendiri saat memesan, estimasi tiba 1-3 hari.'],
            ] as [$icon, $title, $text])
                <div class="col-md-6 col-lg-3">
                    <div class="tk-feature"><div class="ic"><i class="bi {{ $icon }}"></i></div><h6>{{ $title }}</h6><p class="text-muted small mb-0">{{ $text }}</p></div>
                </div>
            @endforeach
        </div>
    </div>
</section>

{{-- ===== KATEGORI + UNGGULAN ===== --}}
<section class="tk-section tk-section-alt">
    <div class="container">
        <div class="d-flex flex-wrap justify-content-between align-items-end gap-2 mb-3">
            <div>
                <span class="tk-eyebrow dark">Katalog</span>
                <h2 class="tk-title mb-0">Buah Unggulan</h2>
            </div>
            <a href="{{ route('products.index') }}" class="btn tk-btn-outline">Semua Produk <i class="bi bi-arrow-right"></i></a>
        </div>
        <div class="d-flex flex-wrap gap-2 mb-4">
            @foreach ($categories as $category)
                <a class="tk-chip" href="{{ route('products.index', ['kategori' => $category->id]) }}">
                    {{ $category->icon }} {{ $category->name }} <span class="text-muted">({{ $category->products_count }})</span>
                </a>
            @endforeach
        </div>
        <div class="row g-4">
            @foreach ($featured as $product)
                <div class="col-sm-6 col-lg-3"><x-product-card :product="$product" /></div>
            @endforeach
        </div>
    </div>
</section>

{{-- ===== CARA PESAN ===== --}}
<section class="tk-section">
    <div class="container">
        <div class="text-center mb-4">
            <span class="tk-eyebrow dark">Cara Pemesanan</span>
            <h2 class="tk-title">Pesan dalam 4 Langkah</h2>
            <div class="tk-title-underline"></div>
        </div>
        <div class="row g-3">
            @foreach ([
                ['1', 'Daftar / Masuk', 'Buat akun customer gratis atau masuk dengan akun Anda.'],
                ['2', 'Pilih Buah', 'Tentukan buah dan jumlah box dari katalog yang tersedia.'],
                ['3', 'Isi Pengiriman', 'Lengkapi alamat dan pilih tanggal pengiriman.'],
                ['4', 'Bayar & Pantau', 'Transfer lalu unggah bukti, pantau status dari akun Anda.'],
            ] as [$n, $title, $text])
                <div class="col-md-6 col-lg-3">
                    <div class="tk-howto"><div class="n">{{ $n }}</div><h6>{{ $title }}</h6><p class="text-muted small mb-0">{{ $text }}</p></div>
                </div>
            @endforeach
        </div>
    </div>
</section>

{{-- ===== CTA ===== --}}
<section class="tk-cta">
    <div class="container text-center">
        <h2 class="mb-2">Siap Memenuhi Kebutuhan Buah Bisnis Anda?</h2>
        <p class="mb-4 opacity-75">Daftar sekarang dan buat pesanan pertama Anda, atau hubungi tim kami untuk kemitraan jangka panjang.</p>
        <div class="d-flex flex-wrap gap-2 justify-content-center">
            @guest
                <a href="{{ route('register') }}" class="btn tk-btn-orange btn-lg">Daftar Gratis</a>
            @endguest
            @auth
                @unless ($isAdminUser)
                    <a href="{{ route('orders.create') }}" class="btn tk-btn-orange btn-lg">Buat Pesanan</a>
                @endunless
            @endauth
            <a href="{{ route('contact') }}" class="btn tk-btn-light btn-lg">Hubungi Kami</a>
        </div>
    </div>
</section>
@endsection
