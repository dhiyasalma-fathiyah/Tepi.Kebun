@extends('layouts.admin')

@section('title', 'Pelanggan')
@section('heading', 'Pelanggan')

@section('content')
<form method="GET" class="d-flex gap-2 mb-3" style="max-width:460px">
    <input type="search" name="q" value="{{ request('q') }}" class="form-control" placeholder="Cari nama, email, atau bisnis...">
    <button class="btn tk-btn-green"><i class="bi bi-search"></i></button>
</form>

<div class="tk-panel p-0">
    <div class="table-responsive">
        <table class="table table-hover mb-0">
            <thead><tr><th>Pelanggan</th><th>Kontak</th><th>Kota</th><th class="text-center">Pesanan</th><th class="text-end">Total Belanja</th><th>Bergabung</th><th class="text-end">Aksi</th></tr></thead>
            <tbody>
            @forelse ($customers as $c)
                <tr>
                    <td>
                        <div class="d-flex align-items-center gap-2">
                            <span class="tk-userchip">@if ($c->avatar_url)<img src="{{ $c->avatar_url }}" alt="" onerror="this.remove()">@endif{{ $c->initials }}</span>
                            <div><strong>{{ $c->name }}</strong><div class="small text-muted">{{ $c->company ?: '—' }}</div></div>
                        </div>
                    </td>
                    <td class="small">{{ $c->email }}<div class="text-muted">{{ $c->phone ?: '—' }}</div></td>
                    <td>{{ $c->city ?: '—' }}</td>
                    <td class="text-center">{{ $c->orders_count }}</td>
                    <td class="text-end fw-semibold">@rupiah($c->spent ?? 0)</td>
                    <td class="small text-muted">{{ $c->created_at->format('d M Y') }}</td>
                    <td class="text-end"><a href="{{ route('admin.customers.show', $c) }}" class="btn btn-sm btn-outline-secondary">Detail</a></td>
                </tr>
            @empty
                <tr><td colspan="7" class="text-center text-muted py-4">Belum ada pelanggan terdaftar.</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
</div>
<div class="mt-3">{{ $customers->links() }}</div>
@endsection
