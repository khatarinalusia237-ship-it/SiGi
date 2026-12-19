@extends('layout')
@section('title','Mapping Plak — SiGi')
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
        <p class="kicker">RANGKUMAN / HASIL CONTOH</p>
        <h1>Mapping Plak</h1>
        <p class="page-meta">18 Des 2026 · Gabungan rahang atas dan bawah</p>
        <h2 class="distribution-title">Distribusi temuan <small>SIMULASI</small></h2>
        <div class="mapping-card">
            <div class="donut-reference"><div class="donut-core"><b>65%</b><small>area normal</small></div></div>
            <div class="mapping-legend">
                <span><i class="dot coral"></i>Plak Gigi <b>18%</b></span>
                <span><i class="dot green"></i>Debris <b>10%</b></span>
                <span><i class="dot blue"></i>Temuan gingiva <b>7%</b></span>
                <span><i class="dot normal"></i>Normal <b>65%</b></span>
            </div>
        </div>
        <p class="chart-note">Persentase dari area yang dipindai.</p>
        <div class="summary-card"><h2>Ringkasan Hasil</h2><p>Sebagian besar area tampak normal. Fokuskan perawatan pada gigi yang perlu dibantu agar gigi dan gusi tetap terawat.</p></div>
        <h2>Rekomendasi dan Solusi</h2>
        <div class="recommend-list">
            <a href="/education"><span>♡</span><div><b>Plak Gigi</b><small>Gunakan pasta gigi berfluoride</small></div><b>›</b></a>
            <a href="/education"><span>♧</span><div><b>Debris</b><small>Bersihkan dengan dental floss</small></div><b>›</b></a>
            <a href="/education"><span>⌁</span><div><b>Kondisi Gingiva</b><small>Pantau tanda perubahan pada gusi</small></div><b>›</b></a>
        </div>
    </section>
</main>
</div>
@endsection
@section('bottomnav')
<nav class="phone-bottom">
    <a href="/home">⌂<small>Home</small></a><a href="/scanner">▦<small>Scanner</small></a><a class="active" href="/mapping">◔<small>Mapping</small></a><a href="/education">▣<small>Edukasi</small></a>
</nav>
@endsection
