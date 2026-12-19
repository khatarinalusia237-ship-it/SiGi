@extends('layout')
@section('title','Lacak Pesanan — SiGi')
@section('content')
<div class="account-shell">
    <aside class="account-sidebar">
        <a class="portal-brand" href="/"><span>S</span><div><b>SiGi</b><small>Portal Pengguna</small></div></a>
        <nav><a href="/home/user">⌂ <span>Beranda</span></a><a href="/scanner">▦ <span>Scanner & Mapping</span></a><a href="/education">◉ <span>Edukasi Personal</span></a><a href="/progress">⌁ <span>Progress Report H+3</span></a><a href="/shop">♙ <span>Toko Alat SiGi</span></a><a class="active" href="/orders">▱ <span>Pesanan & Lacak</span></a><a href="/profile">♙ <span>Profil</span></a><a href="/support">? <span>Bantuan</span></a></nav>
    </aside>
    <main class="checkout-page"><a href="/orders">← Pesanan Saya</a><h1>Pembayaran & Lacak Pesanan</h1><div class="checkout-grid"><section><h2>Pembayaran</h2><div class="payment-tabs"><button class="active">QRIS</button><button>Virtual Account</button><button>E-Wallet</button></div><div class="payment-box"><span>Status Pembayaran</span><b>LUNAS · QRIS</b><hr><div><span>Total</span><strong>Rp 244.000</strong></div></div></section><section><h2>Lacak Lokasi Paket</h2><iframe title="Google Maps lokasi pengiriman" src="https://www.google.com/maps?q=Kurir+SiGi+Yogyakarta&output=embed" loading="lazy"></iframe><div class="track-actions"><button class="primary-btn">Konfirmasi Terima</button><button class="refund-btn">Ajukan Refund</button></div></section></div></main>
</div>
<nav class="portal-mobile-nav"><a href="/home/user">⌂<small>Beranda</small></a><a href="/scanner">▦<small>Scanner</small></a><a href="/education">◉<small>Edukasi</small></a><a class="active" href="/orders">▱<small>Pesanan</small></a></nav>
@endsection
