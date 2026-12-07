<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title') - Tepi Kebun</title>
    @include('partials.head')
</head>
<body>
<div class="tk-auth">
    <div class="tk-auth-side">
        <a href="{{ route('home') }}" class="tk-brand mb-4" style="color:#fff !important"><span class="mark" style="background:var(--orange)"><i class="bi bi-flower1"></i></span> Tepi Kebun</a>
        <h1 class="display-6 mb-3">Buah segar langsung dari kebun, untuk bisnis Anda.</h1>
        <p class="opacity-75 mb-4">Pesan secara online, pantau status pengiriman, dan kelola pembayaran dalam satu akun.</p>
        <ul class="list-unstyled tk-auth-points">
            <li><i class="bi bi-check2-circle"></i> Customer: pesan, lacak, unggah bukti bayar</li>
            <li><i class="bi bi-check2-circle"></i> Admin: kelola katalog, stok, pesanan &amp; pelanggan</li>
            <li><i class="bi bi-check2-circle"></i> Akses otomatis sesuai peran akun</li>
        </ul>
    </div>
    <div class="tk-auth-main">
        <div style="width:100%;max-width:420px">
            <a href="{{ route('home') }}" class="small text-decoration-none"><i class="bi bi-arrow-left"></i> Kembali ke situs</a>
            @yield('form')
        </div>
    </div>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
