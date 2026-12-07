@if ($orders->isEmpty())
    <div class="text-center text-muted py-4">
        <div class="fs-1">🧺</div>
        Belum ada pesanan. <a href="{{ route('orders.create') }}">Buat pesanan pertama Anda</a>.
    </div>
@else
    <div class="table-responsive">
        <table class="table align-middle mb-0">
            <thead><tr><th>Kode</th><th>Tanggal</th><th class="text-end">Total</th><th>Pembayaran</th><th>Status</th><th></th></tr></thead>
            <tbody>
            @foreach ($orders as $order)
                <tr>
                    <td class="fw-bold">{{ $order->order_code }}</td>
                    <td class="small text-muted">{{ $order->created_at->format('d M Y') }}</td>
                    <td class="text-end fw-semibold">@rupiah($order->total_amount)</td>
                    <td><span class="badge text-bg-{{ $order->payment_status_color }}">{{ $order->payment_status_label }}</span></td>
                    <td><span class="badge text-bg-{{ $order->status_color }}">{{ $order->status_label }}</span></td>
                    <td class="text-end"><a href="{{ route('account.orders.show', $order) }}" class="btn btn-sm tk-btn-outline">Detail</a></td>
                </tr>
            @endforeach
            </tbody>
        </table>
    </div>
@endif
