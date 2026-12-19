@extends('care-layout')
@section('title','Profil Binaan — SiGi')
@section('content')
<header class="care-header"><div><h1>Daftar Profil Binaan (Anonim)</h1><p>Kelola kode identitas, preferensi aksesibilitas, dan persetujuan wali.</p></div><button class="care-primary">♙ Tambah Profil Binaan</button></header>
<section class="care-toolbar"><input placeholder="Cari kode inisial atau ID (mis. ID-SLB-01)"><div><button class="active">Semua (12)</button><button>Visual Sederhana</button><button>Audio / Voice-Over</button><button>Pendamping Penuh</button></div></section>
<div class="profiles-layout">
    <section class="care-panel"><h2>Profil Terdaftar SLB Harapan Bangsa</h2>
        <div class="profile-table">
            <div class="profile-row head"><b>Profil / ID</b><b>Usia</b><b>Mode Akses</b><b>Consent Wali</b><b>Plak Terakhir</b></div>
            <a class="profile-row" href="/medical-record/scans"><span><b>Anak A.R.</b><small>ID-SLB-01</small></span><span>8 Thn</span><span>Visual Sederhana</span><span class="pill active">Aktif</span><span>14% (H+3)</span></a>
            <a class="profile-row" href="/medical-record/scans"><span><b>Anak B.K.</b><small>ID-SLB-02</small></span><span>10 Thn</span><span>Audio / Voice-Over</span><span class="pill active">Aktif</span><span>19% (H+0)</span></a>
            <a class="profile-row" href="/medical-record/scans"><span><b>Remaja D.S.</b><small>ID-SLB-03</small></span><span>15 Thn</span><span>Pendamping Penuh</span><span class="pill active">Aktif</span><span>9% (Normal)</span></a>
            <a class="profile-row" href="/medical-record/scans"><span><b>Anak M.N.</b><small>ID-SLB-04</small></span><span>6 Thn</span><span>Sensitivitas Sensorik</span><span class="pill waiting">Menunggu Wali</span><span>Belum Scan</span></a>
        </div>
    </section>
    <aside class="care-panel profile-detail"><h3>Profil Terpilih</h3><b>Anak A.R.</b><small>ID-SLB-01</small><hr><h4>Preferensi Aksesibilitas</h4><p>Teks besar, panduan gambar bertahap, sentuhan visual ringan.</p><h4>Kebersihan Rongga Mulut</h4><p>Fokus pembersihan pada area geraham bawah. Menggunakan pasta gigi fluoride sesuai arahan pendamping.</p><h4>Wali / Pengampu</h4><p>Ibu Ratna W. · Consent aktif hingga 20 Des 2026</p><a class="care-primary" href="/medical-record/scans">Mulai Scan Ulang H+3</a><a class="care-secondary" href="/medical-record/privacy">Ubah Aksesibilitas</a></aside>
</div>
@endsection
