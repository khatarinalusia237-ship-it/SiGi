@extends('layout')
@section('title','Scanner Plak — SiGi')
@section('content')
<div class="feature-portal-shell">
<aside class="feature-sidebar">
    <a class="portal-brand" href="/"><span>S</span><div><b>SiGi</b><small>Portal Pengguna</small></div></a>
    <nav>
        <a href="/home/user">⌂ <span>Beranda</span></a>
        <a class="active" href="/scanner">▦ <span>Scanner & Mapping</span></a>
        <a href="/education">◉ <span>Edukasi Personal</span></a>
        <a href="/progress">⌁ <span>Progress Report H+3</span></a>
        <a href="/shop">♙ <span>Toko Alat SiGi</span></a>
        <a href="/orders">▱ <span>Pesanan & Lacak</span></a>
        <a href="/profile">♙ <span>Profil</span></a>
        <a href="/support">? <span>Bantuan</span></a>
    </nav>
</aside>
<main class="phone-page">
    <header class="phone-header">
        <a class="phone-brand" href="/"><span>S</span><b>PlaqueScan</b></a>
        <span class="device-status">● Perangkat terhubung</span>
    </header>
    <section class="phone-content">
        <p class="kicker">PEMINDAIAN / HASIL CONTOH</p>
        <h1>Scanner Plak</h1>
        <p class="page-meta">18 Des 2026 · 10:15 WIB</p>
        <div class="arch-tabs">
            <button type="button">Upper <small>Gigi atas</small></button>
            <button type="button" class="active">Lower <small>Gigi bawah</small></button>
        </div>
        <div class="scan-preview">
            <div class="scan-badge">● FOTO CONTOH</div>
            <div class="mouth-illustration">
                <div class="gum">╱╲╱╲╱╲╱╲╱╲</div>
                <div class="teeth">▰▰▰▰▰▰▰▰▰</div>
                <i class="marker red">1</i><i class="marker green">2</i><i class="marker blue">3</i>
            </div>
            <span class="frame-count">02 / 02</span>
        </div>
        <div class="legend"><span><i class="dot red"></i>1 Plak</span><span><i class="dot green"></i>2 Debris</span><span><i class="dot blue"></i>3 Gingiva</span></div>
        <h2>Hasil Analisis</h2>
        <div class="result-list">
            <a href="/mapping" class="result-item"><span class="result-thumb coral">P</span><div><b>Plak Gigi <em>Terdeksi</em></b><small>Lapisan plak terlihat pada permukaan gigi.</small></div><span>›</span></a>
            <a href="/mapping" class="result-item"><span class="result-thumb green">D</span><div><b>Debris <em>Ringan</em></b><small>Sisa gigi kotor terdeteksi di sela gigi.</small></div><span>›</span></a>
            <a href="/mapping" class="result-item"><span class="result-thumb blue">G</span><div><b>Kondisi Gingiva <em>Perlu dipantau</em></b><small>Garis gusi bawah tampak perlu perhatian.</small></div><span>›</span></a>
        </div>
        <label class="upload-action">Ambil / Unggah Foto <input type="file" accept="image/*" capture="environment" hidden></label>
    </section>
</main>
</div>
@endsection
@section('bottomnav')
<nav class="phone-bottom">
    <a href="/home">⌂<small>Home</small></a><a class="active" href="/scanner">▦<small>Scanner</small></a><a href="/mapping">◔<small>Mapping</small></a><a href="/education">▣<small>Edukasi</small></a>
</nav>
@endsection
