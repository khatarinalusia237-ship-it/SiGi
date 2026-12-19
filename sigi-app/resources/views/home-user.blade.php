@extends('layout')
@section('title','Beranda Pengguna Umum — SiGi')
@section('content')
<main class="page">
    <div class="page-head">
        <div><span class="eyebrow">Pengguna Umum</span><h1>Halo, {{ $user->name }}</h1><p>Pantau kebersihan rongga mulut dan mulai pemeriksaan edukasi Anda.</p></div>
        <form method="POST" action="/logout">@csrf<button class="btn secondary">Keluar</button></form>
    </div>
    <div class="cards">
        <article class="card mint"><h3>Perangkat</h3><p>Hubungkan scanner SiGi untuk memulai.</p><a class="btn primary" href="/scanner">Hubungkan</a></article>
        <article class="card peach"><h3>Pengingat H+3</h3><p>Belum ada jadwal scan ulang.</p></article>
        <article class="card sage"><h3>Hasil terakhir</h3><p>Belum ada pemindaian.</p><a href="/mapping">Lihat hasil</a></article>
    </div>
    <h2 style="margin-top:34px">Menu Saya</h2>
    <div class="quick-grid">
        <a class="quick" href="/onboarding">🧭<br>Pengenalan</a>
        <a class="quick" href="/questionnaire">📝<br>Kuisioner</a>
        <a class="quick" href="/scanner">🦷<br>Mulai Scan</a>
        <a class="quick" href="/progress">📈<br>Progress</a>
        <a class="quick" href="/education">📚<br>Edukasi</a>
        <a class="quick" href="/shop">🛒<br>Toko Alat</a>
        <a class="quick" href="/notifications">🔔<br>Notifikasi</a>
        <a class="quick" href="/profile">⚙️<br>Profil & Privasi</a>
    </div>
</main>
@endsection
