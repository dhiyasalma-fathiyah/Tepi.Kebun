@extends('layouts.account')

@section('title', 'Pesanan '.$order->order_code.' - Tepi Kebun')

@section('account')
@php
    $flow = ['pending' => 'Pesanan Dibuat', 'processing' => 'Diproses', 'shipped' => 'Dikirim', 'completed' => 'Selesai'];
    $keys = array_keys($flow);
    $currentIndex = array_search($order->status, $keys, true);
    $proofIsPdf = $order->payment_proof && str_ends_with(strtolower($order->payment_proof), '.pdf');
@endphp

<a href="{{ route('account.orders.index') }}" class="small text-decoration-none">&larr; Semua pesanan</a>

<div class="tk-form-card text-center my-3">
    <p class="text-muted mb-1">Kode pesanan</p>
    <div class="d-inline-block border border-2 border-success rounded-3 px-4 py-2 fw-bold fs-4 text-success">{{ $order->order_code }}</div>
    <div class="mt-3 d-flex gap-2 justify-content-center flex-wrap">
        <span class="badge text-bg-{{ $order->status_color }} fs-6">{{ $order->status_label }}</span>
        <span class="badge text-bg-{{ $order->payment_status_color }} fs-6">{{ $order->payment_status_label }}</span>
    </div>

    @if ($order->status === 'cancelled')
        <div class="alert alert-danger mt-3 mb-0">Pesanan ini telah dibatalkan.</div>
    @else
        <div class="tk-steps">
            @foreach ($flow as $key => $label)
                <div class="tk-step {{ $currentIndex !== false && array_search($key, $keys, true) <= $currentIndex ? 'done' : '' }}">
                    <div class="dot"><i class="bi bi-check-lg"></i></div>{{ $label }}
                </div>
            @endforeach
        </div>
    @endif
</div>

<div class="row g-4">
    <div class="col-md-7">
        <div class="tk-form-card h-100">
            <h5><i class="bi bi-bag text-success"></i> Detail Produk</h5>
            <div class="table-responsive">
                <table class="table table-sm align-middle mb-0">
                    <thead><tr><th>Produk</th><th class="text-center">Jml</th><th class="text-end">Subtotal</th></tr></thead>
                    <tbody>
                    @foreach ($order->items as $item)
                        <tr>
                            <td>{{ $item->product_name }}<div class="small text-muted">@rupiah($item->unit_price) / box</div></td>
                            <td class="text-center">{{ $item->quantity }}</td>
                            <td class="text-end fw-semibold">@rupiah($item->subtotal)</td>
                        </tr>
                    @endforeach
                    </tbody>
                    <tfoot>
                        <tr><td colspan="2" class="fw-bold">Total ({{ $summary['boxes'] }} box, {{ $summary['varieties'] }} jenis)</td>
                            <td class="text-end fw-bold text-success fs-5">@rupiah($order->total_amount)</td></tr>
                    </tfoot>
                </table>
            </div>
        </div>
    </div>

    <div class="col-md-5">
        <div class="tk-form-card mb-4">
            <h5><i class="bi bi-geo-alt text-success"></i> Pengiriman</h5>
            <div class="fw-bold">{{ $order->customer_name }}</div>
            <div class="small text-muted">{{ $order->phone }}@if ($order->email) &middot; {{ $order->email }}@endif</div>
            <div class="mt-2 small">{{ $order->address }}, {{ $order->city }} {{ $order->postal_code }}</div>
            @if ($order->delivery_date)
                <div class="mt-2 small"><i class="bi bi-calendar-event"></i> Tanggal kirim: <strong>{{ $order->delivery_date->translatedFormat('l, d F Y') }}</strong></div>
            @endif
            @if ($order->notes) <div class="mt-2 small fst-italic text-muted">&ldquo;{{ $order->notes }}&rdquo;</div> @endif
        </div>

        <div class="tk-form-card">
            <h5><i class="bi bi-credit-card text-success"></i> Pembayaran</h5>
            <div class="fw-bold mb-1">{{ $order->payment_label }}</div>
            @if ($order->payment_method === 'transfer')
                <div class="small text-muted">Transfer ke:</div>
                <div class="fw-bold">{{ config('tepikebun.bank.name') }} {{ config('tepikebun.bank.account') }}</div>
                <div class="small text-muted mb-3">a.n. {{ config('tepikebun.bank.holder') }}</div>

                @if ($order->payment_proof)
                    <div class="small fw-bold mb-1">Bukti pembayaran</div>
                    @if ($proofIsPdf)
                        <a href="{{ route('orders.proof', $order) }}" target="_blank" class="btn btn-sm tk-btn-outline mb-2"><i class="bi bi-file-earmark-pdf"></i> Buka PDF</a>
                    @else
                        <a href="{{ route('orders.proof', $order) }}" target="_blank"><img src="{{ route('orders.proof', $order) }}" alt="Bukti pembayaran" class="tk-proof mb-2"></a>
                    @endif
                @endif

                @if ($order->canUploadProof())
                    <form action="{{ route('account.orders.proof', $order) }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        <label for="payment_proof" class="form-label small fw-bold">{{ $order->payment_proof ? 'Ganti bukti pembayaran' : 'Unggah bukti pembayaran' }}</label>
                        <input type="file" name="payment_proof" id="payment_proof" accept=".jpg,.jpeg,.png,.webp,.pdf"
                               class="form-control form-control-sm @error('payment_proof') is-invalid @enderror">
                        @error('payment_proof') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        <div class="form-text">JPG, PNG, WebP, atau PDF. Maks. 3 MB.</div>
                        <button class="btn tk-btn-green btn-sm w-100 mt-2"><i class="bi bi-upload"></i> Kirim Bukti</button>
                    </form>
                @elseif ($order->payment_status === 'paid')
                    <div class="small text-success"><i class="bi bi-patch-check-fill"></i> Pembayaran terverifikasi{{ $order->paid_at ? ' pada '.$order->paid_at->format('d M Y') : '' }}.</div>
                @endif
            @else
                <div class="small text-muted">Bayar tunai saat pesanan tiba.</div>
            @endif
        </div>
    </div>
</div>

<div class="d-flex flex-wrap gap-2 justify-content-center mt-4">
    <a href="{{ $waLink }}" target="_blank" rel="noopener" class="btn tk-btn-wa"><i class="bi bi-whatsapp"></i> Konfirmasi via WhatsApp</a>
    <a href="{{ route('orders.create') }}" class="btn tk-btn-outline">Pesan Lagi</a>
    @if ($order->canBeCancelled())
        <form action="{{ route('account.orders.cancel', $order) }}" method="POST" onsubmit="return confirm('Batalkan pesanan ini? Stok akan dikembalikan.')">
            @csrf
            <button class="btn btn-outline-danger"><i class="bi bi-x-circle"></i> Batalkan Pesanan</button>
        </form>
    @endif
</div>
@endsection
