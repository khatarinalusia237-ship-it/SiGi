@extends('care-layout')
@section('title','Panduan Edukasi — SiGi')
@section('content')
<header class="care-header"><div><h1>Panduan Edukasi Pendamping & Disabilitas</h1><p>Pilih materi visual, audio, atau adaptasi sensorik sesuai kebutuhan binaan.</p></div><button class="care-secondary">◉ Aktifkan Voice-Over</button></header>
<section class="care-tabs"><button class="active">Semua Panduan</button><button>Visual Sederhana</button><button>Audio / Voice-Over</button><button>Adaptasi Sensorik</button></section>
<div class="care-education-grid">
    <article class="care-panel education-feature"><div class="care-video-art">👨‍👩‍👧‍👦<button>▶</button></div><div><small>Pendamping Penuh</small><h2>Teknik Sikat Gigi Pendampingan Lembut</h2><p>Posisi nyaman dari belakang gigi. Sikat lembut 2 menit.</p><button class="care-primary">○ Putar Video (02:10)</button></div></article>
    <article class="care-panel"><h2>Mengenali Warna Penanda Plak</h2><p><span class="pill coral">Merah = Plak</span> Area perlu dibersihkan secara lembut.</p><p><span class="pill mint">Hijau = Debris</span> Sisa makanan yang perlu dibantu.</p><p><span class="pill blue">Biru = Gingiva</span> Batas gusi yang perlu dipantau.</p></article>
    <article class="care-panel"><h2>Adaptasi Sikat untuk Sensitivitas Sensorik</h2><p>Pilih waktu tenang, beri pemberitahuan sebelum sentuhan, dan gunakan rasa pasta gigi yang diterima binaan.</p><button class="care-secondary">⇩ Unduh Kartu Visual</button></article>
</div>
@endsection
