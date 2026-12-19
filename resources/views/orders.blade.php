@extends('layout')
@section('title','Pesanan & Lacak — SiGi')
@section('content')
<div class="account-shell">
    <aside class="account-sidebar">
        <a class="portal-brand" href="/"><span>S</span><div><b>SiGi</b><small>Portal Pengguna</small></div></a>
        <nav>
            <a href="/home/user">⌂ <span>Beranda</span></a><a href="/scanner">▦ <span>Scanner & Mapping</span></a><a href="/education">◉ <span>Edukasi Personal</span></a><a href="/progress">⌁ <span>Progress Report H+3</span></a><a href="/shop">♙ <span>Toko Alat SiGi</span></a><a class="active" href="/orders">▱ <span>Pesanan & Lacak</span></a><a href="/profile">♙ <span>Profil</span></a><a href="/support">? <span>Bantuan</span></a>
        </nav>
    </aside>
    <main class="account-main"><header class="account-header"><div><p>PESANAN</p><h1>Pesanan Saya</h1></div></header><article class="order-card" style="margin-top:22px"><img class="order-device" src="/images/plaquescan-device.png" alt="PlaqueScan SiGi Cam"><div><small>ORD-2026-1194</small><b>PlaqueScan SiGi Cam Intraoral LED v2</b></div><span>Dalam Pengiriman</span><a href="/orders/ORD-2026-1194/track">Lacak Paket</a></article></main>
</div>
<nav class="portal-mobile-nav"><a href="/home/user">⌂<small>Beranda</small></a><a href="/scanner">▦<small>Scanner</small></a><a href="/education">◉<small>Edukasi</small></a><a class="active" href="/orders">▱<small>Pesanan</small></a></nav>
@endsection
