@extends('layout')
@section('title','Admin — SiGi')
@section('content')
<main class="admin-shell">
    <aside class="admin-sidebar">
        <a class="admin-logo" href="/admin"><span>S</span><b>SiGi Admin</b></a>
        <nav>
            <a class="active" href="/admin">⌂ Dashboard Utama</a>
            <a href="/admin/users">◉ Pengguna & Peran</a>
            <a href="/admin/devices">⌁ Perangkat IoT</a>
            <a href="/admin/scans">▣ Hasil Scan & AI</a>
            <a href="/admin/education">▤ Edukasi CMS</a>
            <a href="/admin/questionnaire">☷ Kuisioner</a>
            <a href="/admin/reminders">◷ Pengingat H+3</a>
            <a href="/admin/analytics">⌁ Analitik PKM-KC</a>
            <a href="/admin/audit-logs">◎ Audit & Keamanan</a>
            <a href="/admin/support">? Pusat Bantuan</a>
            <a href="/admin/accessibility">Aa Aksesibilitas</a>
            <a href="/admin/ai-dataset">◇ Dataset AI</a>
            <a href="/admin/pages">▤ CMS Halaman</a>
            <a href="/admin/notifications">♢ Notifikasi</a>
            <a href="/admin/backup">⇩ Backup & Sistem</a>
        </nav>
    </aside>
    <section class="admin-main">
        <header class="admin-header"><div><small>Panel pengaturan utama</small><h1>Dashboard Admin</h1></div><span>Administrator SiGi</span></header>
        <div class="admin-stats">
            <article class="mint"><small>Pengguna aktif</small><b>1.248</b><span>+12 minggu ini</span></article>
            <article class="peach"><small>Scan hari ini</small><b>86</b><span>14 perlu validasi</span></article>
            <article class="sage"><small>Perangkat IoT</small><b>32</b><span>29 terhubung</span></article>
            <article><small>Tiket terbuka</small><b>7</b><span>3 prioritas</span></article>
        </div>
        <h2>Monitoring Cepat</h2>
        <div class="admin-grid">
            <article><h3>Scan & Validasi AI</h3><p>14 foto memerlukan perhatian admin.</p><a href="/admin/scans">Buka Monitoring →</a></article>
            <article><h3>Pengingat H+3</h3><p>72% pengguna kembali melakukan scan ulang.</p><a href="/admin/reminders">Lihat Otomasi →</a></article>
            <article><h3>Dampak PKM-KC</h3><p>Tren penurunan plak rata-rata 11%.</p><a href="/admin/analytics">Lihat Analitik →</a></article>
        </div>
        <h2>Kelola Toko & Operasional</h2>
        <div class="store-links">
            <a href="#">Pengiriman</a><a href="#">Pemesanan</a><a href="#">Produk</a><a href="#">Kategori</a><a href="#">Stok</a><a href="#">Refund</a><a href="#">Laporan</a><a href="#">Toko</a><a href="#">Ulasan</a><a href="#">Banner</a>
        </div>
    </section>
</main>
@endsection
