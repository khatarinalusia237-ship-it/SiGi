@extends('layout')
@section('title', 'SiGi — Scanner Inovatif Gigi')
@section('content')
<main class="public-shell">
    <section class="public-disclaimer">🛡 <span>Terbuka tanpa login untuk usia 1 tahun–lansia. Media penunjang & edukasi kesehatan mulut — bukan diagnosis klinis.</span><a href="/auth">Buat Akun</a></section>
    <section class="public-grid">
        <article class="public-copy">
            <span class="public-kicker">AKSES GRATIS · TANPA LOGIN</span>
            <h1>Pantau Kebersihan Gigi<br>Keluarga Lebih Mudah</h1>
            <p>Kenali plak, debris, dan kondisi gingiva secara visual dengan kamera intraoral SiGi. Dapatkan pengingat email H+3 setelah masuk akun.</p>
            <div class="public-actions"><a class="primary-btn" href="/scanner">▦ Mulai Scan</a><a class="outline-btn" href="/auth">Buat Akun H+3</a></div>
        </article>
        <article class="public-map-card">
            <span class="public-kicker">SIMULASI INTERAKTIF</span>
            <h2>Mapping Plak Interaktif</h2>
            <div class="public-mouth"><div class="arch upper"></div><i class="m-red">1</i><i class="m-green">2</i><i class="m-blue">3</i><div class="arch lower"></div></div>
            <div class="public-metrics"><span class="red">Merah: Plak (18%)</span><span class="green">Hijau: Debris (9%)</span><span class="blue">Biru: Gingiva (11%)</span></div>
        </article>
    </section>
    <section class="public-cards">
        <article><div class="public-edu-art">👨‍👩‍👧‍👦</div><div><small>Video Edukasi Dasar</small><h2>Teknik Menyikat Gigi Ramah Anak & Disabilitas</h2><a href="/public-education" class="outline-btn">Tonton Gratis</a></div></article>
        <article><div class="public-product-art"><img src="/images/plaquescan-device.png" alt="PlaqueScan SiGi Cam"></div><div><small>Alat Scanner SiGi</small><h2>PlaqueScan SiGi Cam Intraoral LED v2 · Rp 249.000</h2><a href="/shop" class="outline-btn">Lihat Katalog</a></div></article>
    </section>
</main>
@endsection
