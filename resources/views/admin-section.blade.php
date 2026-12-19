@extends('layout')
@section('title',$title.' — Admin SiGi')
@section('content')
<main class="admin-platform">
    <aside class="admin-platform-sidebar">
        <a class="admin-brand" href="/admin"><span>▣</span><div><b>SiGi Admin</b><small>Pusat Kendali & PKM-KC</small></div></a>
        <small class="platform-label">Platform & PKM-KC</small>
        <nav>
            <a href="/admin">▦ <span>Dashboard Utama</span></a>
            <a class="{{ $slug === 'users' ? 'active' : '' }}" href="/admin/users">♙ <span>Pengguna & Peran</span></a>
            <a class="{{ $slug === 'devices' ? 'active' : '' }}" href="/admin/devices">⌁ <span>Perangkat IoT</span></a>
            <a class="{{ $slug === 'scans' ? 'active' : '' }}" href="/admin/scans">▣ <span>Hasil Scan & AI</span></a>
            <a class="{{ $slug === 'education' ? 'active' : '' }}" href="/admin/education">▤ <span>CMS Edukasi & Kuisioner</span></a>
            <a class="{{ $slug === 'reminders' ? 'active' : '' }}" href="/admin/reminders">✉ <span>Pengingat Email H+3</span></a>
            <a class="{{ $slug === 'analytics' ? 'active' : '' }}" href="/admin/analytics">⌁ <span>Analitik PKM-KC</span></a>
        </nav>
        <small class="platform-label">E-Commerce Admin</small>
        <nav>
            <a href="/admin/orders">▱ <span>Pesanan & Pengiriman</span></a>
            <a href="/admin/products">▤ <span>Produk, Kategori & Stok</span></a>
            <a href="/admin/refunds">↩ <span>Refund & Ulasan</span></a>
            <a href="/admin/promotions">⚑ <span>Banner & Laporan Jual</span></a>
        </nav>
        <nav class="system-nav">
            <a class="{{ $slug === 'accessibility' ? 'active' : '' }}" href="/admin/accessibility">♿ <span>Aksesibilitas & Bahasa</span></a>
            <a class="{{ $slug === 'audit-logs' || $slug === 'backup' ? 'active' : '' }}" href="/admin/audit-logs">◎ <span>Audit Log & Backup</span></a>
        </nav>
    </aside>

    <section class="admin-platform-main">
        <header class="admin-page-head">
            <div><h1>{{ $title }}</h1><p>
                @switch($slug)
                    @case('users') Kelola akun pengguna, pendamping disabilitas, verifikasi dokter, consent, dan status akun. @break
                    @case('devices') Lacak nomor seri scanner IoT, lokasi lapangan, firmware, konektivitas, dan tiket kendala. @break
                    @case('scans') Pantau jumlah pemindaian harian, proses analisis AI, dan foto bermasalah dalam mode anonim. @break
                    @case('education') Kelola video, kartu edukasi, aturan rekomendasi, dan kuisioner awal pengguna. @break
                    @case('reminders') Atur template pengingat email H+3, jadwal, status pengiriman, dan tingkat scan ulang. @break
                    @case('analytics') Data anonim tren plak, sekolah/SLB/komunitas terbantu, dan sebaran usia pengguna. @break
                    @case('accessibility') Konfigurasi fitur aksesibilitas, voice-over, bahasa, dan disclaimer wajib. @break
                    @default Pantau riwayat aktivitas admin, sistem backup, kesehatan server, dan keamanan data.
                @endswitch
            </p></div>
            @if($slug === 'users') <button class="admin-action">♙ Tambah Akun Mitra</button>
            @elseif($slug === 'devices') <button class="admin-action">⇩ Dorong Update Firmware v2.2</button>
            @elseif($slug === 'education') <button class="admin-action">＋ Tambah Materi / Pertanyaan</button>
            @elseif($slug === 'reminders') <button class="admin-action">✉ Simpan Template</button>
            @elseif($slug === 'analytics') <button class="admin-action">⇩ Ekspor Data MonEY (PDF)</button>
            @elseif($slug === 'accessibility') <button class="admin-action">▣ Simpan Konfigurasi</button>
            @else <button class="admin-action">◉ Jalankan Backup Sekarang</button>
            @endif
        </header>

        @if($slug === 'users')
            <div class="admin-stat-grid">
                <article><small>Total Pengguna Aktif</small><b>1.284</b></article><article class="sky"><small>Pendamping Disabilitas</small><b>86</b></article><article class="blue"><small>Dokter Perintis Terverifikasi</small><b>24</b></article><article class="peach"><small>Menunggu Verifikasi</small><b>5</b></article>
            </div>
            <section class="admin-filter"><input placeholder="Cari nama, email, atau instansi..."><div><button class="active">Semua Peran</button><button>Pengguna Umum</button><button>Pendamping SLB</button><button>Dokter Perintis</button></div></section>
            <section class="admin-table-card"><table><thead><tr><th>Pengguna & Email</th><th>Peran</th><th>Consent Privasi</th><th>Status Akun</th><th>Aksi</th></tr></thead><tbody>
                <tr><td><b>drg. Naufal Pratama</b><small>naufal.dr@klinikisinya.id</small></td><td><span class="admin-pill blue">Dokter Perintis</span></td><td><span class="admin-pill green">Disetujui</span></td><td><span class="admin-pill peach">Perlu Verifikasi STR</span></td><td><button>Verifikasi</button></td></tr>
                <tr><td><b>Ibu Ratna Wijaya</b><small>ratna@slbharapan.sch.id</small></td><td><span class="admin-pill">Pendamping Disabilitas</span></td><td><span class="admin-pill green">Consent Aktif</span></td><td><span class="admin-pill green">Aktif</span></td><td><button>Kelola</button></td></tr>
                <tr><td><b>Siti Rahmawati</b><small>siti.rahma@gmail.com</small></td><td><span class="admin-pill">Pengguna Umum</span></td><td><span class="admin-pill green">Disetujui + H+3</span></td><td><span class="admin-pill green">Aktif</span></td><td><button>Kelola</button></td></tr>
            </tbody></table></section>
        @elseif($slug === 'devices')
            <div class="admin-stat-grid"><article><small>Perangkat Online</small><b>58 / 64</b></article><article class="blue"><small>Firmware Terkini (v2.2)</small><b>92%</b></article><article class="peach"><small>Tiket Kendala Terbuka</small><b>2</b></article></div>
            <section class="admin-table-card"><table><thead><tr><th>Nomor Seri</th><th>Lokasi Lapangan</th><th>Konektivitas</th><th>Firmware</th><th>Tiket Kendala</th></tr></thead><tbody>
                <tr><td>SIGI-CAM-0482</td><td>SLB Harapan Bangsa</td><td><span class="admin-pill green">Online (Wi-Fi)</span></td><td>v2.1</td><td>Tidak ada</td></tr>
                <tr><td>SIGI-CAM-0319</td><td>SDN 03 Sukamaju</td><td><span class="admin-pill peach">Perlu Cek</span></td><td>v2.0</td><td><span class="admin-pill peach">TIKET-IOT-091</span></td></tr>
                <tr><td>SIGI-CAM-0510</td><td>Puskesmas Melati</td><td><span class="admin-pill green">Online (USB)</span></td><td>v2.1</td><td>Tidak ada</td></tr>
            </tbody></table></section>
        @elseif($slug === 'scans')
            <div class="admin-stat-grid"><article><small>Scan Hari Ini</small><b>342</b></article><article class="sky"><small>Waktu Proses AI Rata-Rata</small><b>1.4 dtk</b></article><article class="peach"><small>Foto Buram / Gagal</small><b>6</b></article></div>
            <section class="admin-table-card"><table><thead><tr><th>ID Scan (Anonim)</th><th>Waktu Proses</th><th>Skor AI</th><th>Status Kualitas</th><th>Tindakan</th></tr></thead><tbody>
                <tr><td>SCH-ANON-8821</td><td>1.2 dtk</td><td>Plak 14% · Debris 9%</td><td><span class="admin-pill green">Validasi Lolos</span></td><td>Foto Disamarkan</td></tr>
                <tr><td>SCH-ANON-8828</td><td>1.8 dtk</td><td>Pencahayaan Kurang</td><td><span class="admin-pill peach">Flag Buram</span></td><td><button>Kirim Panduan</button></td></tr>
            </tbody></table></section>
        @elseif($slug === 'education')
            <div class="admin-content-grid">
                <section class="admin-panel"><h2>Konten Dental Edukasi</h2><div class="admin-list"><b>Video: Sikat Gigi Geraham (2 Menit)<small>Durasi 00:02:00 · Aktif</small></b><b>Kartu: Manfaat Fluoride<small>Publik · Aktif</small></b><b>Audio: Panduan Pendamping Disabilitas<small>Voice-over Indonesia · Aktif</small></b></div></section>
                <section class="admin-panel"><h2>Daftar Kuisioner Awal</h2><div class="admin-list"><b>Q1 · Kebiasaan sikat gigi<small>Berapa kali menyikat gigi?</small></b><b>Q2 · Fluoride<small>Apakah menggunakan pasta berfluoride?</small></b><b>Q3 · Aksesibilitas<small>Kebutuhan pendamping atau voice-over?</small></b></div></section>
            </div>
        @elseif($slug === 'reminders')
            <div class="admin-stat-grid"><article><small>Email Terkirim 7 Hari</small><b>418</b></article><article class="blue"><small>Tingkat Kembali H+3</small><b>78%</b></article><article class="peach"><small>Gagal / Bounce</small><b>3</b></article></div>
            <div class="admin-content-grid"><section class="admin-panel"><h2>Template Email Pengingat H+3</h2><label>Subjek <input value="Waktunya cek ulang kebersihan gigi hari ke-3!"></label><label>Isi Pesan<textarea rows="8">Halo {nama}, sudah 3 hari sejak scan pertama. Yuk lakukan scan ulang H+3 untuk membandingkan kondisi gigi hari pertama dan hari ke-3!</textarea></label></section><section class="admin-panel"><h2>Log Pengiriman Terbaru</h2><div class="admin-list"><b>siti.rahma@gmail.com<small>19 Des · Terkirim</small></b><b>ratna@slbharapan.sch.id<small>19 Des · Terkirim</small></b><b>budi.santoso99@gmail.com<small>19 Des · Gagal</small></b></div></section></div>
        @elseif($slug === 'analytics')
            <div class="admin-stat-grid"><article><small>Rata-Rata Penurunan Plak</small><b>-11.4%</b></article><article class="blue"><small>Sekolah & SLB Terbantu</small><b>14 Mitra</b></article><article class="peach"><small>Rentang Usia Aktif</small><b>1–74 Thn</b></article></div>
            <section class="admin-panel"><h2>Sebaran Kelompok Pengguna (Anonim)</h2><div class="admin-bars"><div><span>Anak-anak (1–12 Tahun)</span><i style="width:42%"></i><b>42%</b></div><div><span>Penyandang Disabilitas</span><i style="width:26%"></i><b>26%</b></div><div><span>Dewasa & Mahasiswa</span><i style="width:22%"></i><b>22%</b></div><div><span>Lansia</span><i style="width:10%"></i><b>10%</b></div></div></section>
        @elseif($slug === 'accessibility')
            <div class="admin-content-grid"><section class="admin-panel"><h2>Fitur Aksesibilitas Global</h2><div class="admin-list"><b>Tombol Teks Besar & Kontras Tinggi<small>Aktif di halaman publik</small></b><b>Voice-Over Bahasa Indonesia<small>Aktif</small></b><b>Target Sentuh Minimum 48px<small>Sesuai konfigurasi</small></b></div></section><section class="admin-panel"><h2>Bahasa & Disclaimer Wajib</h2><div class="admin-list"><b>Bahasa Utama: Indonesia (Aktif)</b><b>Disclaimer Non-Diagnosis<small>Media penunjang & edukasi — bukan diagnosis klinis.</small></b></div></section></div>
        @else
            <div class="admin-stat-grid"><article><small>Backup Terakhir</small><b>19 Des · 03:00</b></article><article class="blue"><small>Aktivitas Admin 24 Jam</small><b>18</b></article><article class="sky"><small>Privasi</small><b>100% Anonim</b></article></div>
            <section class="admin-table-card"><table><thead><tr><th>Waktu</th><th>Admin</th><th>Aktivitas</th><th>Status</th></tr></thead><tbody><tr><td>19 Des · 09:12</td><td>Admin Utama</td><td>Memperbarui template email H+3</td><td><span class="admin-pill green">Tercatat</span></td></tr><tr><td>19 Des · 08:45</td><td>Admin Toko</td><td>Input resi pesanan ORD-2026-1191</td><td><span class="admin-pill green">Tercatat</span></td></tr><tr><td>19 Des · 03:00</td><td>Sistem Otomatis</td><td>Backup basis data</td><td><span class="admin-pill green">Berhasil</span></td></tr></tbody></table></section>
        @endif
    </section>
</main>
@endsection
