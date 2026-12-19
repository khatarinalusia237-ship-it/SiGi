@extends('layout')
@section('title','Beranda — SiGi')
@section('content')
<main class="page">
    <div class="page-head"><div><span class="eyebrow">Beranda Akun</span><h1>Halo, {{ $user->name }}</h1><p>Ringkasan kondisi rongga mulut dan langkah berikutnya.</p></div><form method="POST" action="/logout">@csrf<button class="btn secondary">Keluar</button></form></div>
    <div class="cards">
        <article class="card mint"><h3>Perangkat</h3><p>Belum ada perangkat terhubung</p><a class="btn primary" href="/scanner">Hubungkan</a></article>
        <article class="card peach"><h3>Pengingat H+3</h3><p>Scan ulang berikutnya belum dijadwalkan.</p></article>
        <article class="card sage"><h3>Hasil terakhir</h3><p>Belum ada pemindaian.</p><a href="/mapping">Lihat mapping</a></article>
    </div>
    <h2 style="margin-top:34px">Akses cepat</h2>
    <div class="quick-grid">
        <a class="quick" href="/scanner">🦷<br>Mulai Scan</a>
        <a class="quick" href="/progress">📈<br>Progress</a>
        <a class="quick" href="/shop">🛒<br>Toko Alat</a>
        <a class="quick" href="/medical-record">🩺<br>Rekam Edukasi</a>
    </div>
</main>
@endsection
