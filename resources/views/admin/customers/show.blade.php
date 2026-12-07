@extends('layouts.admin')

@section('title', $customer->name)
@section('heading', 'Detail Pelanggan')

@section('content')
<a href="{{ route('admin.customers.index') }}" class="small text-decoration-none">&larr; Kembali ke daftar</a>

<div class="row g-4 mt-1">
    <div class="col-lg-4">
        <div class="tk-panel text-center">
            <div class="tk-avatar mb-2">@if ($customer->avatar_url)<img src="{{ $customer->avatar_url }}" alt="" onerror="this.remove()">@endif{{ $customer->initials }}</div>
            <h5 class="mb-0">{{ $customer->name }}</h5>
            <div class="text-muted small mb-3">{{ $customer->company ?: 'Tanpa nama bisnis' }}</div>
            <div class="text-start small">
                <div class="mb-1"><i class="bi bi-envelope"></i> {{ $customer->email }}</div>
                <div class="mb-1"><i class="bi bi-telephone"></i> {{ $customer->phone ?: '—' }}</div>
                <div class="mb-1"><i class="bi bi-geo-alt"></i> {{ $customer->address ?: '—' }}{{ $customer->city ? ', '.$customer->city : '' }} {{ $customer->postal_code }}</div>
                <div class="text-muted"><i class="bi bi-calendar"></i> Bergabung {{ $customer->created_at->format('d M Y') }}</div>
            </div>
        </div>
    </div>
    <div class="col-lg-8">
        <div class="tk-panel p-0">
            <div class="p-3 pb-0"><h6>Riwayat Pesanan ({{ $orders->count() }})</h6></div>
            <div class="table-responsive">
                <table class="table mb-0">
                    <thead><tr><th>Kode</th><th>Tanggal</th><th class="text-end">Total</th><th>Bayar</th><th>Status</th><th></th></tr></thead>
                    <tbody>
                    @forelse ($orders as $o)
                        <tr>
                            <td class="fw-bold">{{ $o->order_code }}</td>
                            <td class="small text-muted">{{ $o->created_at->format('d M Y') }}</td>
                            <td class="text-end">@rupiah($o->total_amount)</td>
                            <td><span class="badge text-bg-{{ $o->payment_status_color }}">{{ $o->payment_status_label }}</span></td>
                            <td><span class="badge text-bg-{{ $o->status_color }}">{{ $o->status_label }}</span></td>
                            <td class="text-end"><a href="{{ route('admin.orders.show', $o) }}" class="btn btn-sm btn-outline-secondary">Buka</a></td>
                        </tr>
                    @empty
                        <tr><td colspan="6" class="text-center text-muted py-4">Belum ada pesanan.</td></tr>
                    @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection
