@extends('layouts.account')

@section('title', 'Akun Saya - Tepi Kebun')

@section('account')
<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
    <div>
        <h2 class="tk-title mb-0">Halo, {{ \Illuminate\Support\Str::before($user->name, ' ') }} 👋</h2>
        <div class="text-muted">Pantau pesanan dan kelola akun Anda di sini.</div>
    </div>
    <a href="{{ route('orders.create') }}" class="btn tk-btn-orange"><i class="bi bi-bag-plus"></i> Buat Pesanan</a>
</div>

<div class="row g-3 mb-4">
    <div class="col-6 col-xl-3"><div class="tk-stat"><div class="label">Total Pesanan</div><div class="value">{{ $stats['orders'] }}</div></div></div>
    <div class="col-6 col-xl-3"><div class="tk-stat orange"><div class="label">Sedang Berjalan</div><div class="value">{{ $stats['active'] }}</div></div></div>
    <div class="col-6 col-xl-3"><div class="tk-stat"><div class="label">Total Box Dipesan</div><div class="value">{{ number_format($stats['boxes'], 0, ',', '.') }}</div></div></div>
    <div class="col-6 col-xl-3"><div class="tk-stat"><div class="label">Total Belanja</div><div class="value fs-5">@rupiah($stats['spent'])</div></div></div>
</div>

@if ($needsPayment->isNotEmpty())
    <div class="alert alert-warning d-flex gap-2 align-items-start">
        <i class="bi bi-exclamation-triangle-fill"></i>
        <div>
            <strong>{{ $needsPayment->count() }} pesanan menunggu bukti pembayaran.</strong>
            @foreach ($needsPayment as $o)
                <a class="ms-1" href="{{ route('account.orders.show', $o) }}">{{ $o->order_code }}</a>
            @endforeach
        </div>
    </div>
@endif

@if ($profileCompleteness < 100)
    <div class="tk-form-card mb-4">
        <div class="d-flex justify-content-between align-items-center mb-1">
            <strong>Lengkapi profil Anda</strong><span class="small text-muted">{{ $profileCompleteness }}%</span>
        </div>
        <div class="progress mb-2" style="height:8px"><div class="progress-bar bg-success" style="width: {{ $profileCompleteness }}%"></div></div>
        <div class="small text-muted">Alamat dan kontak yang lengkap akan terisi otomatis di form pemesanan. <a href="{{ route('account.profile') }}">Lengkapi sekarang</a></div>
    </div>
@endif

<div class="tk-form-card">
    <div class="d-flex justify-content-between align-items-center mb-2">
        <h5 class="mb-0"><i class="bi bi-clock-history text-success"></i> Pesanan Terbaru</h5>
        <a href="{{ route('account.orders.index') }}" class="small">Lihat semua</a>
    </div>
    @include('account.orders._table', ['orders' => $recent])
</div>
@endsection
