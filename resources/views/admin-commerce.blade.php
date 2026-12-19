@extends('layout')
@section('title',$title.' — Admin SiGi')
@section('content')
<main class="admin-platform">
    <aside class="admin-platform-sidebar">
        <a class="admin-brand" href="/admin"><span>▣</span><div><b>SiGi Admin</b><small>Pusat Kendali & PKM-KC</small></div></a>
        <small class="platform-label">Platform & PKM-KC</small>
        <nav><a href="/admin">▦ <span>Dashboard Utama</span></a><a href="/admin/users">♙ <span>Pengguna & Peran</span></a><a href="/admin/devices">⌁ <span>Perangkat IoT</span></a><a href="/admin/scans">▣ <span>Hasil Scan & AI</span></a><a href="/admin/education">▤ <span>CMS Edukasi & Kuisioner</span></a><a href="/admin/reminders">✉ <span>Pengingat Email H+3</span></a><a href="/admin/analytics">⌁ <span>Analitik PKM-KC</span></a></nav>
        <small class="platform-label">E-Commerce Admin</small>
        <nav><a class="{{ $slug === 'orders' ? 'active' : '' }}" href="/admin/orders">▱ <span>Pesanan & Pengiriman</span></a><a class="{{ $slug === 'products' ? 'active' : '' }}" href="/admin/products">▤ <span>Produk, Kategori & Stok</span></a><a class="{{ $slug === 'refunds' ? 'active' : '' }}" href="/admin/refunds">↩ <span>Refund & Ulasan</span></a><a class="{{ $slug === 'promotions' ? 'active' : '' }}" href="/admin/promotions">⚑ <span>Banner & Laporan Jual</span></a></nav>
    </aside>
    <section class="admin-platform-main">
        <header class="admin-page-head"><div><h1>{{ $title }}</h1><p>Kelola operasional toko SiGi, inventori, pesanan, promosi, refund, dan laporan penjualan.</p></div><button class="admin-action">@if($slug === 'orders') ↗ Atur Tarif Ongkir @elseif($slug === 'products') ＋ Tambah Produk Baru @elseif($slug === 'refunds') ↩ Proses Permintaan @else ＋ Tambah Banner / Voucher @endif</button></header>
        @if($slug === 'orders')
            <div class="admin-stat-grid"><article class="peach"><small>Perlu Dikirim</small><b>7</b></article><article class="blue"><small>Dalam Pengiriman</small><b>14</b></article><article><small>Pesanan Selesai</small><b>142</b></article><article class="sky"><small>Kurir Aktif</small><b>JNE · J&T · SiCepat</b></article></div>
            <section class="admin-table-card"><table><thead><tr><th>No. Pesanan</th><th>Pembeli & Produk</th><th>Total + Ongkir</th><th>Status</th><th>Aksi</th></tr></thead><tbody><tr><td>ORD-2026-1194</td><td><b>SLB Harapan Bangsa</b><br>2× SIGI-CAM-LED · QRIS Lunas</td><td>Rp718.000</td><td><span class="admin-pill peach">Siap Dikirim</span></td><td><button>Input Resi</button></td></tr><tr><td>ORD-2026-1191</td><td><b>Siti Rahmawati</b><br>1× SiGi Cam LED · VA</td><td>Rp365.000</td><td><span class="admin-pill blue">Dalam Perjalanan</span></td><td><button>Lacak Paket</button></td></tr></tbody></table></section>
        @elseif($slug === 'products')
            <div class="admin-stat-grid"><article><small>Kategori Aktif</small><b>4</b></article><article class="blue"><small>Total Stok Tersedia</small><b>128 Unit</b></article><article class="peach"><small>Peringatan Stok Menipis</small><b>3 Produk</b></article></div>
            <section class="admin-table-card"><table><thead><tr><th>Produk</th><th>Kategori</th><th>Harga</th><th>Stok</th><th>Aksi</th></tr></thead><tbody><tr><td>SiGi Intraoral Cam LED v2</td><td>Scanner IoT</td><td>Rp340.000</td><td>42 Unit</td><td><button>Ubah Stok</button></td></tr><tr><td>Kepala Kamera Cadangan Steril</td><td>Aksesori</td><td>Rp75.000</td><td>3 Unit (Menipis)</td><td><button>Restock</button></td></tr><tr><td>Paket Edukasi SLB & Sikat Lembut</td><td>Kit Disabilitas</td><td>Rp420.000</td><td>28 Unit</td><td><button>Ubah Stok</button></td></tr></tbody></table></section>
        @elseif($slug === 'refunds')
            <div class="admin-content-grid"><section class="admin-panel"><h2>Permohonan Pengembalian Dana</h2><div class="admin-list"><b>RFD-2026-014 · Rp348.000<small>Pembeli: Andi Pratama · Alasan: Kamera tidak kompatibel</small></b></div></section><section class="admin-panel"><h2>Ulasan Produk Terbaru</h2><div class="admin-list"><b>Ibu Ratna W. · ★★★★★<small>Lampu LED membantu anak ketika pemindaian.</small></b><b>Siti Rahmawati · ★★★★★<small>Pengiriman cepat dan edukasi mudah dipahami.</small></b></div></section></div>
        @else
            <div class="admin-stat-grid"><article><small>Omzet Bulan Ini</small><b>Rp18.450.000</b></article><article class="blue"><small>Unit Terjual</small><b>52 Unit</b></article><article class="peach"><small>Voucher Terpakai</small><b>29</b></article></div>
            <section class="admin-panel"><h2>Banner Promosi Aktif</h2><div class="admin-promo-grid"><article class="sky"><small>Aktif · Beranda Toko</small><h3>Promo Paket Sekolah & SLB</h3><p>Diskon 15% untuk pembelian 3+ unit.</p></article><article class="peach"><small>Aktif · Checkout</small><h3>Voucher Ongkir Ongkir SIGISEHAT10</h3><p>Potongan Rp20.000 untuk wilayah Indonesia.</p></article></div></section>
        @endif
    </section>
</main>
@endsection
