@extends('layout')
@section('title','Progress Report H+3 — SiGi')
@section('content')
<div class="portal-shell">
    <aside class="portal-sidebar">
        <a class="portal-brand" href="/"><span>S</span><div><b>SiGi</b><small>Portal Pengguna</small></div></a>
        <nav><a href="/home/user">⌂ <span>Beranda</span></a><a href="/scanner">▦ <span>Scanner & Mapping</span></a><a href="/education">◉ <span>Edukasi Personal</span></a><a class="active" href="/progress">⌁ <span>Progress Report H+3</span></a><a href="/shop">♙ <span>Toko Alat SiGi</span></a><a href="/orders">▱ <span>Pesanan & Lacak</span></a><a href="/profile">♙ <span>Profil & Bantuan</span></a></nav>
        <div class="sidebar-note">Media penunjang & edukasi — bukan diagnosis klinis.</div>
    </aside>
    <main class="portal-main">
        <div class="progress-top"><div><a href="/home/user">←</a><h1>Progress Report & Pengingat H+3</h1></div><div><span class="active-pill">✓ Pengingat Aktif</span><button class="primary-btn">⇩ Unduh Laporan PDF</button></div></div>
        <div class="progress-grid">
            <article class="comparison-card"><h2>Perbandingan H+0 vs H+3</h2><div class="before-after"><div><div class="teeth-card">🦷<i></i></div><b>Hari ke-1 (H+0)</b><small><mark>18%</mark> Plak</small></div><div><div class="teeth-card improved">🦷<i></i></div><b>Hari ke-3 (H+3)</b><small><mark>8%</mark> Plak</small></div></div></article>
            <article class="chart-card"><h2>Grafik Perkembangan Plak</h2><div class="line-chart"><span class="p1"></span><span class="p2"></span><span class="p3"></span><span class="p4"></span></div><div class="chart-labels"><small>H+0 (18%)</small><small>H+1</small><small>H+2</small><small>H+3 (8%)</small></div></article>
        </div>
        <article class="history-card"><h2>Riwayat Pemeriksaan</h2><div class="history-row"><b>19 Des 2026</b><span>Scan Ulang H+3</span><span>Plak 8% · Debris 7% · Normal 75%</span><em>Selesai</em></div><div class="history-row"><b>16 Des 2026</b><span>Scan Pertama H+0</span><span>Plak 18% · Debris 9% · Normal 62%</span><em>Selesai</em></div></article>
    </main>
</div>
<nav class="portal-mobile-nav"><a href="/home/user">⌂<small>Beranda</small></a><a href="/scanner">▦<small>Scanner</small></a><a class="active" href="/progress">⌁<small>Progress</small></a><a href="/shop">♙<small>Toko</small></a></nav>
@endsection
