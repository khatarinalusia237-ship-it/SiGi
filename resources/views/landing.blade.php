@extends('layout')
@section('title', 'SiGi — Scanner Inovatif Gigi')
@section('content')
<main>
    <section class="hero">
        <div>
            <span class="eyebrow">PlaqueScan · SiGi</span>
            <h1>Pantau kesehatan rongga mulut dengan lebih mudah.</h1>
            <p>SiGi membantu mengenali area plak, mendukung kebiasaan menyikat gigi, dan memberikan edukasi yang dapat diakses semua kalangan.</p>
            <div class="actions">
                <a class="btn primary" href="/auth">Mulai Sekarang</a>
                <a class="btn secondary" href="/public-education">Lihat Edukasi</a>
            </div>
        </div>
        <div class="hero-card">
            <div class="tooth">🦷</div>
            <div class="status-pill">● Perangkat siap dihubungkan</div>
            <div class="mini-grid">
                <div><strong>Scanner</strong><span>Foto / IoT</span></div>
                <div><strong>Mapping</strong><span>Area gigi</span></div>
                <div><strong>Edukasi</strong><span>Personal</span></div>
            </div>
        </div>
    </section>
    <section class="section">
        <h2>Kenali area rongga mulut</h2>
        <div class="feature-grid">
            <article class="feature mint"><span>01</span><h3>Scanner Plak</h3><p>Pindai foto Upper atau Lower untuk melihat area yang perlu diperhatikan.</p></article>
            <article class="feature peach"><span>02</span><h3>Mapping Plak</h3><p>Visual area Plak, Debris, Gingiva, dan Normal secara sederhana.</p></article>
            <article class="feature sage"><span>03</span><h3>Edukasi Personal</h3><p>Panduan menyikat, fluoride, floss, dan reminder H+3.</p></article>
        </div>
    </section>
    <section class="disclaimer">⚕️ SiGi merupakan media penunjang dan edukasi, bukan alat diagnosis klinis. Konsultasikan keluhan gigi/gusi kepada tenaga kesehatan.</section>
</main>
@endsection
