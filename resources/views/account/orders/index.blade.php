@extends('layouts.account')

@section('title', 'Pesanan Saya - Tepi Kebun')

@section('account')
<h2 class="tk-title mb-0">Pesanan Saya</h2>
<div class="tk-title-underline"></div>

<div class="d-flex flex-wrap gap-2 mb-3">
    <a class="tk-chip {{ ! $status ? 'active' : '' }}" href="{{ route('account.orders.index') }}">Semua <span class="opacity-75">({{ $counts->sum() }})</span></a>
    @foreach (\App\Models\Order::STATUSES as $key => [$label])
        <a class="tk-chip {{ $status === $key ? 'active' : '' }}" href="{{ route('account.orders.index', ['status' => $key]) }}">{{ $label }} <span class="opacity-75">({{ $counts->get($key, 0) }})</span></a>
    @endforeach
</div>

<div class="tk-form-card">
    @include('account.orders._table', ['orders' => $orders])
</div>
<div class="mt-3">{{ $orders->links() }}</div>
@endsection
