@extends('care-layout')
@section('title','Laporan Berkala — SiGi')
@section('content')
<header class="care-header"><div><h1>Laporan Berkala & Berbagi Aman</h1><p>Ringkasan tren H+0 ke H+3 dan pembagian read-only terikat izin.</p></div><button class="care-primary">▤ Unduh Laporan PDF</button></header>
<div class="report-layout">
    <section class="care-panel"><h2>Perkembangan Plak H+0 ke H+3 (Anonim)</h2>
        <div class="report-bars">
            <div><b>Anak A.R. (ID-SLB-01)</b><span><i style="width:65%"></i></span><small>22% → 14% (turun 8%)</small></div>
            <div><b>Remaja D.S. (ID-SLB-03)</b><span><i style="width:28%"></i></span><small>18% → 9% (turun 9%)</small></div>
            <div><b>Anak B.K. (ID-SLB-02)</b><span><i style="width:45%"></i></span><small>19% → Menunggu H+3</small></div>
        </div>
    </section>
    <aside class="care-panel"><h2>↗ Tautan Dokter Perintis (24 Jam)</h2><p>Bagikan ringkasan anonim agar dokter mitra dapat melihat data yang telah mendapat izin.</p><div class="share-box"><b>Tautan Aktif Saat Ini</b><code>sigi.id/share/slb-01-24j</code><small>Berlaku sampai 20 Des 2026, 09:11 WIB</small></div><button class="care-primary">Salin Tautan Read-Only</button><button class="care-secondary">Batalkan Akses Sekarang</button></aside>
</div>
@endsection
