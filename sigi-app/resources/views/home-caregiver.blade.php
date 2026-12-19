@extends('layout')
@section('title','Beranda Pendamping — SiGi')
@section('content')
<main class="page">
    <div class="page-head">
        <div><span class="eyebrow">Pendamping Disabilitas</span><h1>Halo, {{ $user->name }}</h1><p>Kelola profil binaan, pemantauan edukasi, dan jadwal pendampingan.</p></div>
        <form method="POST" action="/logout">@csrf<button class="btn secondary">Keluar</button></form>
    </div>
    <div class="cards">
        <article class="card mint"><h3>Profil binaan aktif</h3><p>Belum ada profil binaan.</p><a class="btn primary" href="/medical-record/profiles">Kelola Profil</a></article>
        <article class="card peach"><h3>Scan ulang terdekat</h3><p>Belum ada jadwal H+3.</p></article>
        <article class="card sage"><h3>Pengingat hari ini</h3><p>Belum ada jadwal perawatan.</p></article>
    </div>
    <h2 style="margin-top:34px">Menu Pendamping</h2>
    <div class="quick-grid">
        <a class="quick" href="/medical-record/profiles">👥<br>Profil Binaan</a>
        <a class="quick" href="/medical-record">📋<br>Ringkasan Rekam Edukasi</a>
        <a class="quick" href="/scanner">🦷<br>Scan Binaan</a>
        <a class="quick" href="/education">🎧<br>Panduan Aksesibel</a>
        <a class="quick" href="/progress">📈<br>Progress Binaan</a>
        <a class="quick" href="/notifications">🔔<br>Pengingat</a>
        <a class="quick" href="/profile">🔒<br>Privasi & Berbagi</a>
        <a class="quick" href="/support">❓<br>Bantuan</a>
    </div>
    <div class="disclaimer" style="margin-top:24px">Area ini adalah media pendampingan dan edukasi, bukan diagnosis klinis.</div>
</main>
@endsection
