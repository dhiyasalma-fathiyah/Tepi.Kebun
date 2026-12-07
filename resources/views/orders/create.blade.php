@extends('layouts.app')

@section('title', 'Form Pemesanan - Tepi Kebun')

@section('content')
@php
    // Tentukan langkah awal: bila ada error validasi, buka langkah yang bermasalah.
    $step1Fields = ['items'];
    $step2Fields = ['customer_name', 'phone', 'email', 'address', 'city', 'postal_code', 'delivery_date', 'notes'];
    $startStep = 1;
    if ($errors->hasAny($step2Fields)) { $startStep = 2; }
    if ($errors->hasAny(['payment_method', 'payment_proof', 'terms'])) { $startStep = 3; }
    if ($errors->has('items')) { $startStep = 1; }
@endphp

<div class="tk-page-head">
    <h1 class="tk-title mb-1">Form Pemesanan</h1>
    <p class="text-muted mb-0">Pilih buah, isi data pengiriman, lalu selesaikan pembayaran. Pesanan Anda tercatat dan bisa dipantau dari akun.</p>
</div>

{{-- Stepper --}}
<ol class="tk-stepper" id="stepper">
    <li data-step="1" class="active"><span class="num">1</span><span class="lbl">Pilih Produk</span></li>
    <li data-step="2"><span class="num">2</span><span class="lbl">Pengiriman</span></li>
    <li data-step="3"><span class="num">3</span><span class="lbl">Pembayaran</span></li>
</ol>

<form action="{{ route('orders.store') }}" method="POST" enctype="multipart/form-data" id="orderForm" novalidate>
    @csrf
    <div class="row g-4">
        <div class="col-lg-8">

            {{-- ============ LANGKAH 1: PRODUK ============ --}}
            <section class="tk-wiz-step tk-form-card" data-step="1">
                <h5><i class="bi bi-basket3 text-success"></i> Pilih Buah &amp; Jumlah (box)</h5>

                @error('items')
                    <div class="alert alert-danger py-2 small">{{ $message }}</div>
                @enderror

                <div class="row g-2 mb-3">
                    <div class="col-md-7">
                        <div class="input-group">
                            <span class="input-group-text bg-white"><i class="bi bi-search"></i></span>
                            <input type="search" id="productSearch" class="form-control" placeholder="Cari buah...">
                        </div>
                    </div>
                    <div class="col-md-5">
                        <select id="categoryFilter" class="form-select">
                            <option value="">Semua kategori</option>
                            @foreach ($grouped as $categoryName => $items)
                                <option value="{{ $categoryName }}">{{ $categoryName }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>

                @foreach ($grouped as $categoryName => $items)
                    <div class="tk-cat-group" data-category="{{ $categoryName }}">
                        <div class="fw-bold text-muted small text-uppercase mt-3 mb-2">{{ $items->first()->category->icon }} {{ $categoryName }}</div>
                        <div class="d-grid gap-2">
                            @foreach ($items as $product)
                                @php $qty = (int) old('items.'.$product->id, $preselected === $product->id ? 1 : 0); @endphp
                                <div class="tk-item-row {{ $qty > 0 ? 'selected' : '' }}"
                                     data-id="{{ $product->id }}" data-name="{{ $product->product_name }}"
                                     data-price="{{ $product->price_per_box }}" data-stock="{{ $product->stock }}"
                                     data-weight="{{ $product->weight_per_box }}">
                                    <x-product-image :product="$product" ratio="1x1" class="thumb" />
                                    <div class="flex-grow-1">
                                        <div class="fw-bold">{{ $product->product_name }}
                                            <span class="tk-badge {{ $product->grade === 'A' ? 'tk-badge-a' : 'tk-badge-b' }}">Grade {{ $product->grade }}</span>
                                        </div>
                                        <div class="tk-price">@rupiah($product->price_per_box) <small>/ box &middot; {{ rtrim(rtrim(number_format($product->weight_per_box, 1, ',', '.'), '0'), ',') }} kg &middot; stok {{ $product->stock }}</small></div>
                                    </div>
                                    <div class="tk-qty">
                                        <button type="button" data-step="-1" aria-label="Kurangi">&minus;</button>
                                        <input type="number" class="qty" name="items[{{ $product->id }}]" value="{{ $qty }}"
                                               min="0" max="{{ $product->stock }}" aria-label="Jumlah {{ $product->product_name }}">
                                        <button type="button" data-step="1" aria-label="Tambah">+</button>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>
                @endforeach
                <div id="noResult" class="text-muted text-center py-4 d-none">Tidak ada buah yang cocok dengan pencarian.</div>
            </section>

            {{-- ============ LANGKAH 2: PENGIRIMAN ============ --}}
            <section class="tk-wiz-step tk-form-card" data-step="2" hidden>
                <h5><i class="bi bi-geo-alt text-success"></i> Data Penerima &amp; Pengiriman</h5>
                <div class="row g-3">
                    <div class="col-md-6">
                        <label for="customer_name" class="form-label">Nama penerima / bisnis <span class="text-danger">*</span></label>
                        <input type="text" id="customer_name" name="customer_name" value="{{ old('customer_name', $user->company ?: $user->name) }}" required
                               class="form-control @error('customer_name') is-invalid @enderror" placeholder="Contoh: Toko Buah Segar">
                        @error('customer_name') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>
                    <div class="col-md-6">
                        <label for="phone" class="form-label">Telepon / WhatsApp <span class="text-danger">*</span></label>
                        <input type="tel" id="phone" name="phone" value="{{ old('phone', $user->phone) }}" required
                               class="form-control @error('phone') is-invalid @enderror" placeholder="081234567890">
                        @error('phone') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>
                    <div class="col-12">
                        <label for="email" class="form-label">Email <span class="text-muted fw-normal">(untuk notifikasi, opsional)</span></label>
                        <input type="email" id="email" name="email" value="{{ old('email', $user->email) }}"
                               class="form-control @error('email') is-invalid @enderror" placeholder="nama@email.com">
                        @error('email') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>
                    <div class="col-12">
                        <label for="address" class="form-label">Alamat lengkap <span class="text-danger">*</span></label>
                        <textarea id="address" name="address" rows="3" required class="form-control @error('address') is-invalid @enderror"
                                  placeholder="Nama jalan, nomor, RT/RW, kelurahan, kecamatan">{{ old('address', $user->address) }}</textarea>
                        @error('address') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>
                    <div class="col-md-5">
                        <label for="city" class="form-label">Kota / Kabupaten <span class="text-danger">*</span></label>
                        <input type="text" id="city" name="city" value="{{ old('city', $user->city) }}" required
                               class="form-control @error('city') is-invalid @enderror">
                        @error('city') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>
                    <div class="col-md-3">
                        <label for="postal_code" class="form-label">Kode pos <span class="text-danger">*</span></label>
                        <input type="text" id="postal_code" name="postal_code" value="{{ old('postal_code', $user->postal_code) }}" required inputmode="numeric" maxlength="5"
                               class="form-control @error('postal_code') is-invalid @enderror">
                        @error('postal_code') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>
                    <div class="col-md-4">
                        <label for="delivery_date" class="form-label">Tanggal kirim <span class="text-danger">*</span></label>
                        <input type="date" id="delivery_date" name="delivery_date" value="{{ old('delivery_date', $minDate) }}" min="{{ $minDate }}" max="{{ $maxDate }}" required
                               class="form-control @error('delivery_date') is-invalid @enderror">
                        @error('delivery_date') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>
                    <div class="col-12">
                        <label for="notes" class="form-label">Catatan untuk penjual <span class="text-muted fw-normal">(opsional)</span></label>
                        <textarea id="notes" name="notes" rows="2" maxlength="500" class="form-control @error('notes') is-invalid @enderror"
                                  placeholder="Contoh: kirim pagi hari, pisang jangan terlalu matang">{{ old('notes') }}</textarea>
                        @error('notes') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>
                </div>
            </section>

            {{-- ============ LANGKAH 3: PEMBAYARAN ============ --}}
            <section class="tk-wiz-step" data-step="3" hidden>
                <div class="tk-form-card mb-4">
                    <h5><i class="bi bi-credit-card text-success"></i> Metode Pembayaran</h5>
                    <div class="row g-2">
                        @foreach ($paymentMethods as $value => $label)
                            <div class="col-md-6">
                                <label class="tk-pay-option">
                                    <input type="radio" class="form-check-input mt-0" name="payment_method" value="{{ $value }}"
                                           @checked(old('payment_method', 'transfer') === $value)>
                                    <span class="fw-bold">{{ $label }}</span>
                                </label>
                            </div>
                        @endforeach
                    </div>
                    @error('payment_method') <div class="text-danger small mt-2">{{ $message }}</div> @enderror

                    {{-- Detail transfer + upload bukti --}}
                    <div id="transferBox" class="mt-3">
                        <div class="tk-bank">
                            <div class="small text-muted">Transfer ke rekening</div>
                            <div class="fw-bold fs-5">{{ config('tepikebun.bank.name') }} {{ config('tepikebun.bank.account') }}</div>
                            <div class="small text-muted">a.n. {{ config('tepikebun.bank.holder') }}</div>
                        </div>
                        <label for="payment_proof" class="form-label mt-3">Unggah bukti transfer <span class="text-muted fw-normal">(opsional, bisa menyusul dari halaman pesanan)</span></label>
                        <input type="file" id="payment_proof" name="payment_proof" accept=".jpg,.jpeg,.png,.webp,.pdf"
                               class="form-control @error('payment_proof') is-invalid @enderror">
                        @error('payment_proof') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        <div class="form-text">JPG, PNG, WebP, atau PDF. Maks. 3 MB.</div>
                    </div>
                    <div id="codBox" class="mt-3 small text-muted d-none"><i class="bi bi-info-circle"></i> Siapkan pembayaran tunai saat pesanan tiba.</div>
                </div>

                <div class="tk-form-card">
                    <h5><i class="bi bi-clipboard-check text-success"></i> Tinjau Pesanan</h5>
                    <div class="small text-muted">Dikirim ke</div>
                    <div id="reviewShip" class="mb-3 fw-semibold">&mdash;</div>
                    <div class="form-check">
                        <input class="form-check-input @error('terms') is-invalid @enderror" type="checkbox" name="terms" id="terms" value="1" @checked(old('terms'))>
                        <label class="form-check-label small" for="terms">Saya telah memeriksa pesanan dan menyetujui syarat pemesanan Tepi Kebun (pembatalan hanya bisa selama status "Menunggu").</label>
                        @error('terms') <div class="invalid-feedback d-block">{{ $message }}</div> @enderror
                    </div>
                </div>
            </section>

            <div class="d-flex justify-content-between mt-4">
                <button type="button" class="btn tk-btn-outline" id="btnPrev"><i class="bi bi-arrow-left"></i> Kembali</button>
                <button type="button" class="btn tk-btn-green" id="btnNext">Lanjut <i class="bi bi-arrow-right"></i></button>
                <button type="submit" class="btn tk-btn-orange d-none" id="btnSubmit"><i class="bi bi-send"></i> Buat Pesanan</button>
            </div>
            <div id="stepError" class="text-danger small mt-2 d-none"></div>
        </div>

        {{-- Ringkasan (sticky) --}}
        <div class="col-lg-4">
            <div class="tk-form-card tk-summary">
                <h5><i class="bi bi-receipt text-success"></i> Ringkasan Pesanan</h5>
                <div id="summaryLines" class="mb-1"></div>
                <div id="summaryEmpty" class="text-muted small py-3 text-center">Belum ada produk dipilih.</div>
                <div class="d-flex justify-content-between small text-muted"><span>Total berat</span><span id="totalWeight">0 kg</span></div>
                <div class="d-flex justify-content-between small text-muted"><span>Jumlah</span><span id="totalBoxes">0 box</span></div>
                <div class="total"><span>Total</span><span id="grandTotal">Rp 0</span></div>
                <div class="small text-muted mt-2"><i class="bi bi-shield-check"></i> Stok dicek ulang saat pesanan dibuat.</div>
            </div>
        </div>
    </div>
</form>
@endsection

@push('scripts')
<script>
(function () {
    const START = {{ $startStep }};
    const rows = document.querySelectorAll('.tk-item-row');
    const sections = document.querySelectorAll('.tk-wiz-step');
    const stepperItems = document.querySelectorAll('#stepper li');
    const btnPrev = document.getElementById('btnPrev');
    const btnNext = document.getElementById('btnNext');
    const btnSubmit = document.getElementById('btnSubmit');
    const stepError = document.getElementById('stepError');
    const rupiah = n => 'Rp ' + Math.round(n).toLocaleString('id-ID');
    let current = START;
    let boxes = 0;

    /* ---------- Ringkasan & qty ---------- */
    function clamp(input, row) {
        const max = parseInt(row.dataset.stock, 10);
        let v = parseInt(input.value, 10);
        if (isNaN(v) || v < 0) v = 0;
        if (v > max) v = max;
        input.value = v;
        return v;
    }
    function refresh() {
        let total = 0, weight = 0; boxes = 0;
        const linesBox = document.getElementById('summaryLines');
        linesBox.innerHTML = '';
        rows.forEach(row => {
            const qty = clamp(row.querySelector('.qty'), row);
            row.classList.toggle('selected', qty > 0);
            if (qty === 0) return;
            const subtotal = qty * parseFloat(row.dataset.price);
            total += subtotal; boxes += qty; weight += qty * parseFloat(row.dataset.weight);
            const line = document.createElement('div');
            line.className = 'line';
            const name = document.createElement('span');
            name.textContent = row.dataset.name + ' × ' + qty;
            const sub = document.createElement('strong');
            sub.textContent = rupiah(subtotal);
            line.append(name, sub);
            linesBox.appendChild(line);
        });
        document.getElementById('summaryEmpty').style.display = boxes ? 'none' : 'block';
        document.getElementById('grandTotal').textContent = rupiah(total);
        document.getElementById('totalBoxes').textContent = boxes + ' box';
        document.getElementById('totalWeight').textContent = (Math.round(weight * 10) / 10).toLocaleString('id-ID') + ' kg';
    }
    rows.forEach(row => {
        const input = row.querySelector('.qty');
        row.querySelectorAll('[data-step]').forEach(btn => btn.addEventListener('click', () => {
            input.value = (parseInt(input.value, 10) || 0) + parseInt(btn.dataset.step, 10);
            refresh();
        }));
        input.addEventListener('input', refresh);
    });

    /* ---------- Cari & filter ---------- */
    const search = document.getElementById('productSearch');
    const catFilter = document.getElementById('categoryFilter');
    function applyFilter() {
        const q = search.value.trim().toLowerCase();
        const cat = catFilter.value;
        let visible = 0;
        document.querySelectorAll('.tk-cat-group').forEach(group => {
            const catOk = !cat || group.dataset.category === cat;
            let any = false;
            group.querySelectorAll('.tk-item-row').forEach(row => {
                const ok = catOk && (!q || row.dataset.name.toLowerCase().includes(q));
                row.classList.toggle('d-none', !ok);
                if (ok) { any = true; visible++; }
            });
            group.classList.toggle('d-none', !any);
        });
        document.getElementById('noResult').classList.toggle('d-none', visible > 0);
    }
    search.addEventListener('input', applyFilter);
    catFilter.addEventListener('change', applyFilter);

    /* ---------- Metode pembayaran ---------- */
    function syncPayment() {
        const method = document.querySelector('input[name="payment_method"]:checked')?.value;
        document.getElementById('transferBox').classList.toggle('d-none', method !== 'transfer');
        document.getElementById('codBox').classList.toggle('d-none', method !== 'cod');
    }
    document.querySelectorAll('input[name="payment_method"]').forEach(r => r.addEventListener('change', syncPayment));

    /* ---------- Wizard ---------- */
    function show(step) {
        current = step;
        sections.forEach(s => { s.hidden = parseInt(s.dataset.step, 10) !== step; });
        stepperItems.forEach(li => {
            const n = parseInt(li.dataset.step, 10);
            li.classList.toggle('active', n === step);
            li.classList.toggle('done', n < step);
        });
        btnPrev.style.visibility = step === 1 ? 'hidden' : 'visible';
        btnNext.classList.toggle('d-none', step === 3);
        btnSubmit.classList.toggle('d-none', step !== 3);
        stepError.classList.add('d-none');
        if (step === 3) fillReview();
        window.scrollTo({ top: document.getElementById('stepper').offsetTop - 90, behavior: 'smooth' });
    }
    function fillReview() {
        const v = id => document.getElementById(id).value.trim();
        document.getElementById('reviewShip').innerHTML = '';
        const lines = [v('customer_name') + ' · ' + v('phone'), v('address') + ', ' + v('city') + ' ' + v('postal_code'), 'Tanggal kirim: ' + v('delivery_date')];
        lines.forEach(t => { const d = document.createElement('div'); d.textContent = t; document.getElementById('reviewShip').appendChild(d); });
    }
    function validate(step) {
        let msg = '';
        if (step === 1 && boxes === 0) msg = 'Pilih minimal satu buah (jumlah minimal 1 box).';
        if (step === 2) {
            const required = ['customer_name', 'phone', 'address', 'city', 'postal_code', 'delivery_date'];
            const empty = required.find(id => !document.getElementById(id).value.trim());
            if (empty) { msg = 'Lengkapi semua kolom bertanda *.'; document.getElementById(empty).focus(); }
            else if (!/^(\+?62|0)[0-9]{8,13}$/.test(document.getElementById('phone').value.trim())) msg = 'Format nomor telepon tidak valid (contoh: 081234567890).';
            else if (!/^[0-9]{5}$/.test(document.getElementById('postal_code').value.trim())) msg = 'Kode pos harus 5 digit angka.';
        }
        stepError.textContent = msg;
        stepError.classList.toggle('d-none', msg === '');
        return msg === '';
    }
    btnNext.addEventListener('click', () => { if (validate(current)) show(current + 1); });
    btnPrev.addEventListener('click', () => show(current - 1));
    stepperItems.forEach(li => li.addEventListener('click', () => {
        const target = parseInt(li.dataset.step, 10);
        if (target < current) show(target);
    }));
    document.getElementById('orderForm').addEventListener('submit', e => {
        if (!document.getElementById('terms').checked) {
            e.preventDefault();
            stepError.textContent = 'Centang persetujuan syarat pemesanan terlebih dahulu.';
            stepError.classList.remove('d-none');
        }
    });

    refresh(); syncPayment(); show(START);
})();
</script>
@endpush
