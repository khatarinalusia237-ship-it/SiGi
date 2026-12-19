@extends('layout')
@section('title','Beranda — SiGi')
@section('content')
<div class="portal-shell">
    <aside class="portal-sidebar">
        <a class="portal-brand" href="/"><span>S</span><div><b>SiGi</b><small>Portal Pengguna</small></div></a>
        <nav>
            <a class="active" href="/home/user">⌂ <span>Beranda</span></a>
            <a href="/scanner">▦ <span>Scanner & Mapping</span></a>
            <a href="/education">◉ <span>Edukasi Personal</span></a>
            <a href="/progress">⌁ <span>Progress Report H+3</span></a>
            <a href="/shop">♙ <span>Toko Alat SiGi</span></a>
            <a href="/orders">▱ <span>Pesanan & Lacak</span></a>
            <a href="/profile">♙ <span>Profil & Bantuan</span></a>
        </nav>
        <div class="sidebar-note">Media penunjang & edukasi — bukan diagnosis klinis.</div>
    </aside>
    <main class="portal-main">
        <header class="portal-header"><div><h1>Selamat Datang Kembali, {{ explode(' ', $user->name)[0] }}</h1><p>Ringkasan kesehatan rongga mulut, jadwal scan ulang, dan akses cepat SiGi.</p></div><div class="header-actions"><a href="/notifications">♧</a><a class="primary-btn" href="/scanner">▦ Mulai Scan Baru</a></div></header>
        <section class="portal-grid">
            <article class="reminder-card">
                <small>Pengingat Email H+3</small><h2>Waktunya Scan Ulang Hari ke-3!</h2>
                <p>Lakukan pemindaian ulang untuk membandingkan kondisi plak dari hari pertama.</p>
                <div><a class="primary-btn" href="/scanner">Mulai Scan Sekarang</a><a class="outline-btn" href="/progress">Lihat Progress</a></div>
            </article>
            <article class="latest-card"><h3>Hasil Scan Terakhir (H+0)</h3><div class="metric-row"><div class="mint"><span>Area Normal</span><b>62%</b></div><div class="coral"><span>Area Plak</span><b>18%</b></div></div><p>Media edukasi & pemantauan kebersihan — bukan diagnosis klinis.</p></article>
        </section>
        <section class="quick-section"><h2>Menu Utama</h2><div class="quick-cards">
            <a href="/education"><b>▷</b><div><h3>Edukasi Personal</h3><p>Video, jadwal 2× sehari, dan rubrik Tahukah Kamu?</p></div></a>
            <a href="/questionnaire"><b>▤</b><div><h3>Kuisioner Kebiasaan</h3><p>Pertanyaan awal untuk personalisasi rekomendasi.</p></div></a>
            <a href="/shop"><b>♙</b><div><h3>Toko Alat SiGi</h3><p>Kamera intraoral, kepala cadangan, dan paket edukasi.</p></div></a>
        </div></section>
    </main>
</div>
<nav class="portal-mobile-nav"><a class="active" href="/home/user">⌂<small>Beranda</small></a><a href="/scanner">▦<small>Scanner</small></a><a href="/progress">⌁<small>Progress</small></a><a href="/shop">♙<small>Toko</small></a></nav>
@endsection
