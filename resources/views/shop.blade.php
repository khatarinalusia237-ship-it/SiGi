@extends('layout')
@section('title','Toko Alat SiGi')
@section('content')
<div class="portal-shell shop-shell">
    <aside class="portal-sidebar">
        <a class="portal-brand" href="/"><span>S</span><div><b>SiGi</b><small>Portal Pengguna</small></div></a>
        <nav><a href="/home/user">⌂ <span>Beranda</span></a><a href="/scanner">▦ <span>Scanner & Mapping</span></a><a href="/education">◉ <span>Edukasi Personal</span></a><a href="/progress">⌁ <span>Progress Report H+3</span></a><a class="active" href="/shop">♙ <span>Toko Alat SiGi</span></a><a href="/orders">▱ <span>Pesanan & Lacak</span></a></nav>
    </aside>
    <main class="portal-main shop-main">
        <header class="shop-header"><div><h1>Katalog Alat Scanner SiGi</h1><p>Temukan perangkat dan paket edukasi, tanpa login untuk melihat katalog.</p></div><a href="/checkout">🛒 <b>Keranjang</b> <span>1</span></a></header>
        <div class="shop-tools"><input placeholder="Cari produk..."><select><option>Semua Kategori</option><option>Alat Scanner</option><option>Aksesori</option><option>Paket Edukasi</option></select></div>
        <div class="shop-layout">
            <section class="product-grid">
                <article class="product-card"><div class="product-image scanner-img"><img src="/images/plaquescan-device.png" alt="PlaqueScan SiGi Cam intraoral LED"></div><div class="product-info"><small>Stok 24 · ★ 4.9 (128 ulasan)</small><h2>PlaqueScan SiGi Cam Intraoral LED v2</h2><p>Kamera LED anti kabut untuk HP & laptop via USB/Wi-Fi.</p><div><b>Rp 249.000</b><a href="/checkout">+ Keranjang</a></div></div></article>
                <article class="product-card"><div class="product-image family-img">👨‍👩‍👧‍👦</div><div class="product-info"><small>Stok 5 · ★ 5.0 (42 ulasan)</small><h2>Paket Edukasi Keluarga & SLB</h2><p>1 SiGi Cam + panduan visual dan paket video edukasi.</p><div><b>Rp 329.000</b><a href="/checkout">+ Keranjang</a></div></div></article>
            </section>
            <aside class="checkout-summary"><h2>Ringkasan Checkout</h2><div class="summary-item"><span>SiGi Cam v2 ×1</span><button>×</button></div><label>Kode Voucher<input value="PKMK20"></label><dl><div><dt>Subtotal</dt><dd>Rp 249.000</dd></div><div><dt>Ongkir</dt><dd>Rp 15.000</dd></div><div><dt>Voucher</dt><dd>-Rp 20.000</dd></div><div class="total"><dt>Total</dt><dd>Rp 244.000</dd></div></dl><a class="primary-btn" href="/checkout">Lanjut Pembayaran</a></aside>
        </div>
    </main>
</div>
<nav class="portal-mobile-nav"><a href="/home/user">⌂<small>Beranda</small></a><a href="/scanner">▦<small>Scanner</small></a><a href="/progress">⌁<small>Progress</small></a><a class="active" href="/shop">♙<small>Toko</small></a></nav>
@endsection
