@extends('layout')
@section('title','Bantuan — SiGi')
@section('content')
<div class="account-shell">
    <aside class="account-sidebar">
        <a class="portal-brand" href="/"><span>S</span><div><b>SiGi</b><small>Portal Pengguna</small></div></a>
        <nav>
            <a href="/home/user">⌂ <span>Beranda</span></a>
            <a href="/scanner">▦ <span>Scanner & Mapping</span></a>
            <a href="/education">◉ <span>Edukasi Personal</span></a>
            <a href="/progress">⌁ <span>Progress Report H+3</span></a>
            <a href="/shop">♙ <span>Toko Alat SiGi</span></a>
            <a href="/orders">▱ <span>Pesanan & Lacak</span></a>
            <a href="/profile">♙ <span>Profil</span></a>
            <a class="active" href="/support">? <span>Bantuan</span></a>
        </nav>
    </aside>
    <main class="account-main">
        <header class="account-header"><div><p>PUSAT BANTUAN</p><h1>Akun, Notifikasi & Bantuan</h1><span>Cari jawaban atau kirim kendala kepada tim SiGi.</span></div></header>
        <div class="support-grid">
            <section class="profile-card"><h2>FAQ Populer</h2>
                <details open><summary>Bagaimana menghubungkan kamera SiGi?</summary><p>Aktifkan perangkat, beri izin kamera/browser, lalu pilih kamera SiGi pada pengaturan perangkat.</p></details>
                <details><summary>Kenapa foto hasil scan buram?</summary><p>Gunakan pencahayaan cukup, jaga jarak 2 cm, dan bersihkan lensa kamera.</p></details>
                <details><summary>Kapan pengingat email H+3 dikirim?</summary><p>Pengingat dijadwalkan tiga hari setelah scan pertama jika fitur aktif.</p></details>
            </section>
            <section class="profile-card"><h2>Kirim Tiket Kendala</h2><label>Kategori<select><option>Kamera / Koneksi IoT</option><option>Akun</option><option>Pesanan & Pengiriman</option></select></label><label>Deskripsi Kendala<textarea rows="6" placeholder="Tuliskan kendala yang dialami..."></textarea></label><button type="button" class="primary-btn">Kirim Laporan</button></section>
        </div>
    </main>
</div>
<nav class="portal-mobile-nav"><a href="/home/user">⌂<small>Beranda</small></a><a href="/scanner">▦<small>Scanner</small></a><a href="/education">◉<small>Edukasi</small></a><a class="active" href="/support">? <small>Bantuan</small></a></nav>
@endsection
