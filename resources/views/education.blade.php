@extends('layout')
@section('title','Dental Edukasi — SiGi')
@section('content')
<main class="phone-page">
    <header class="phone-header">
        <a class="phone-brand" href="/"><span>S</span><b>PlaqueScan</b></a>
        <span class="device-status">● Perangkat terhubung</span>
    </header>
    <section class="phone-content">
        <p class="kicker">PANDUAN / PERAWATAN HARIAN</p>
        <h1>Dental Edukasi</h1>
        <p class="page-meta">Panduan menyikat gigi dan memilih pasta gigi.</p>
        <article class="video-card">
            <div class="video-art"><span>VIDEO TUTORIAL</span><div class="brush">🪥</div><div class="tooth-model">🦷</div><button aria-label="Putar video">▶</button></div>
            <h3>Teknik menyikat gigi yang benar</h3>
            <p>Video Health Canada · Bahasa Inggris</p>
            <a href="#tutorial" class="video-button">Tonton Video →</a>
        </article>
        <h2>Kebiasaan sehari-hari</h2>
        <div class="habit-grid">
            <article><b>◷</b><h3>Waktu menyikat</h3><p>2× sehari: pagi dan malam, 2 menit setiap kali.</p></article>
            <article><b>♡</b><h3>Pasta gigi</h3><p>Pilih yang mengandung fluoride untuk membantu enamel.</p></article>
        </div>
        <button class="did-you-know">✧ <span><b>Tahukah Kamu?</b><small>Plak yang mengeras menjadi karang gigi dan bisa tidak hilang hanya dengan menyikat.</small></span> ›</button>
    </section>
</main>
@endsection
@section('bottomnav')
<nav class="phone-bottom">
    <a href="/home">⌂<small>Home</small></a><a href="/scanner">▦<small>Scanner</small></a><a href="/mapping">◔<small>Mapping</small></a><a class="active" href="/education">▣<small>Edukasi</small></a>
</nav>
@endsection
