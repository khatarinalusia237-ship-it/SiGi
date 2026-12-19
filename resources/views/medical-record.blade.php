@extends('care-layout')
@section('title','Ringkasan Pendamping — SiGi')
@section('content')
<header class="care-header"><div><h1>Ringkasan Pendamping</h1><p>Pantau profil binaan dan jadwal pemindaian secara privasi.</p></div></header>
<section class="care-alert">ⓘ Foto disamarkan secara default. Media ini hanya untuk pemantauan edukasi, bukan diagnosis klinis.</section>
<div class="care-stat-grid">
    <article><small>Profil Aktif</small><b>4</b><span>3 memiliki consent aktif</span></article>
    <article><small>Scan H+3 Terdekat</small><b>2</b><span>Dalam 3 hari</span></article>
    <article><small>Pengingat Hari Ini</small><b>3</b><span>Catatan kebiasaan</span></article>
</div>
<section class="care-panel"><h2>Peringatan & Jadwal</h2><div class="schedule-row"><span>□ Anak A.R.</span><b>Scan ulang H+3 · 12:00</b><a href="/medical-record/scans">Lihat</a></div><div class="schedule-row"><span>□ Anak B.K.</span><b>Checklist kebiasaan · 18:00</b><a href="/medical-record/habits">Lihat</a></div></section>
@endsection
