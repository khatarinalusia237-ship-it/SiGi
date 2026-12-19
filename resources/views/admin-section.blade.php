@extends('layout')
@section('title',$title.' — Admin SiGi')
@section('content')
<main class="admin-shell">
    <aside class="admin-sidebar">
        <a class="admin-logo" href="/admin"><span>S</span><b>SiGi Admin</b></a>
        <nav>
            <a href="/admin">⌂ Dashboard Utama</a>
            @foreach($sections as $sectionSlug => $sectionTitle)
                <a class="{{ $sectionSlug === $slug ? 'active' : '' }}" href="/admin/{{ $sectionSlug }}">{{ $sectionTitle }}</a>
            @endforeach
        </nav>
    </aside>
    <section class="admin-main">
        <header class="admin-header"><div><small>Administrator / {{ $slug }}</small><h1>{{ $title }}</h1></div><a href="/admin">Kembali ke Dashboard</a></header>
        <div class="admin-detail-card">
            <h2>Panel {{ $title }}</h2>
            <p>Konfigurasi, daftar data, dan tindakan untuk modul ini tersedia pada dashboard MVP.</p>
            @if($slug === 'devices')
                <div class="iot-device-preview"><img src="/images/plaquescan-device.png" alt="PlaqueScan SiGi perangkat IoT"><div><b>PlaqueScan SiGi Cam LED v2</b><p>SIGI-CAM-0482 · Firmware 1.2.0 · Terhubung</p></div></div>
            @endif
            <div class="admin-toolbar"><input placeholder="Cari data..."><button>+ Tambah / Konfigurasi</button></div>
            <table><thead><tr><th>Nama / Item</th><th>Status</th><th>Terakhir diperbarui</th><th>Aksi</th></tr></thead><tbody><tr><td>Contoh data {{ $title }}</td><td><span class="status-ok">Aktif</span></td><td>19 Des 2026</td><td><a href="#">Kelola</a></td></tr></tbody></table>
        </div>
    </section>
</main>
@endsection
