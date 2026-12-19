@extends('layout')
@section('title','Profil — SiGi')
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
            <a class="active" href="/profile">♙ <span>Profil</span></a>
            <a href="/support">? <span>Bantuan</span></a>
        </nav>
    </aside>
    <main class="account-main">
        <header class="account-header"><div><p>AKUN PRIBADI</p><h1>Profil & Pengaturan</h1><span>Kelola biodata, foto profil, keamanan, perangkat, dan privasi.</span></div></header>
        <div class="profile-grid">
            <section class="profile-card identity-card">
                <div class="avatar-wrap"><div class="profile-avatar">S</div><label>Ubah Foto Profil<input type="file" accept="image/*" hidden></label></div>
                <form>
                    <h2>Biodata Akun</h2>
                    <label>Nama Lengkap<input value="Sari"></label>
                    <div class="form-two"><label>Email<input type="email" value="sari@email.com"></label><label>Nomor HP<input value="0812-3456-7890"></label></div>
                    <label>Tanggal Lahir<input type="date" value="2005-01-16"></label>
                    <button type="button" class="primary-btn">Simpan Perubahan</button>
                </form>
            </section>
            <aside class="profile-side">
                <section class="profile-card"><h2>Keamanan Akun</h2><label>Password Lama<input type="password"></label><label>Password Baru<input type="password"></label><button type="button" class="outline-btn">Ubah Password</button></section>
                <section class="profile-card"><h2>Perangkat & Privasi</h2><div class="device-profile"><img src="/images/plaquescan-device.png" alt="PlaqueScan SiGi"><b>PlaqueScan SIGI-CAM-0482</b><small>Perangkat aktif</small></div><label class="toggle-row"><span>Izin Dataset AI Anonim</span><input type="checkbox"></label></section>
            </aside>
        </div>
    </main>
</div>
<nav class="portal-mobile-nav"><a href="/home/user">⌂<small>Beranda</small></a><a href="/scanner">▦<small>Scanner</small></a><a href="/education">◉<small>Edukasi</small></a><a class="active" href="/profile">♙<small>Profil</small></a></nav>
@endsection
