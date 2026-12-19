@extends('layout')
@section('title','Beranda Dokter Perintis — SiGi')
@section('content')
<main class="page">
    <div class="page-head">
        <div><span class="eyebrow">Dokter Perintis · Menunggu verifikasi jika diperlukan</span><h1>Halo, {{ $user->name }}</h1><p>Lihat ringkasan pasien yang membagikan akses secara berizin dan terbatas.</p></div>
        <form method="POST" action="/logout">@csrf<button class="btn secondary">Keluar</button></form>
    </div>
    <div class="cards">
        <article class="card mint"><h3>Akses berbagi aktif</h3><p>Belum ada tautan read-only diterima.</p></article>
        <article class="card peach"><h3>Konsultasi edukasi</h3><p>Semua akses dan dokumentasi terbatas.</p></article>
        <article class="card sage"><h3>Status akun</h3><p>Peran: Dokter Perintis.</p></article>
    </div>
    <h2 style="margin-top:34px">Menu Dokter Perintis</h2>
    <div class="quick-grid">
        <a class="quick" href="/medical-record">👤<br>Pasien Berizin</a>
        <a class="quick" href="/progress">📊<br>Ringkasan Progress</a>
        <a class="quick" href="/education">📚<br>Materi Edukasi</a>
        <a class="quick" href="/support">🛠️<br>Bantuan Mitra</a>
    </div>
    <div class="disclaimer" style="margin-top:24px">Lihat hanya data yang dibagikan pengguna; SiGi bukan alat diagnosis klinis.</div>
</main>
@endsection
