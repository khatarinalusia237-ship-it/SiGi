@extends('care-layout')
@section('title','Riwayat Scan — SiGi')
@section('content')
@php use App\Models\ScanRecord; $connectedScans = ScanRecord::where('profile_code','ID-SLB-01')->latest()->get(); @endphp
<header class="care-header"><div><h1>Riwayat Scan & Perbandingan H+3</h1><p>Foto disamarkan default untuk menjaga privasi profil disabilitas.</p></div><select class="care-select"><option>Anak A.R. (ID-SLB-01)</option><option>Anak B.K. (ID-SLB-02)</option></select></header>
<section class="care-alert">⊘ Foto disamarkan secara default. Untuk membuka foto perlu izin pendamping, aksi tercatat dalam log privasi. <button>Buka Sementara (izin)</button></section>
<div class="scan-compare-grid">
    <article class="care-panel scan-card"><small>HARI PERTAMA (H+0)</small><h2>16 Des 2026 · Gigi Atas & Bawah</h2><div class="scan-photo private">♙<b>Foto Scan Disamarkan</b><small>Ringkasan area tanpa memunculkan identitas</small></div><div class="scan-metrics"><span class="coral">Plak (Merah)<b>22%</b></span><span class="mint">Debris (Hijau)<b>14%</b></span><span class="blue">Gingiva (Biru)<b>8%</b></span></div></article>
    <article class="care-panel scan-card"><small>SCAN ULANG (H+3)</small><h2>19 Des 2026 · Gigi Atas & Bawah</h2><div class="scan-photo private">♙<b>Foto Scan Disamarkan</b><small>Ringkasan area tanpa memunculkan identitas</small></div><div class="scan-metrics"><span class="coral">Plak (Merah)<b>14% (Turun 8%)</b></span><span class="mint">Debris (Hijau)<b>9%</b></span><span class="blue">Gingiva (Biru)<b>6%</b></span></div></article>
</div>
<section class="care-panel"><h2>Log Pemindaian Terakhir</h2><table class="care-table"><thead><tr><th>Tanggal</th><th>Profil</th><th>Area Scan</th><th>Kualitas Foto</th><th>Ringkasan Edukasi</th></tr></thead><tbody><tr><td>19 Des 2026</td><td>Anak A.R.</td><td>Upper & Lower</td><td><span class="pill active">Jelas</span></td><td>Lanjutkan sikat 2× sehari & fluoride</td></tr><tr><td>16 Des 2026</td><td>Anak A.R.</td><td>Upper & Lower</td><td><span class="pill active">Jelas</span></td><td>Fokus geraham bawah kanan</td></tr></tbody></table></section>
@if($connectedScans->isNotEmpty())
<section class="care-panel"><h2>Data Terhubung dari Admin Monitoring</h2><table class="care-table"><thead><tr><th>ID Anonim</th><th>Waktu</th><th>Hasil AI</th><th>Status</th></tr></thead><tbody>@foreach($connectedScans as $scan)<tr><td>{{ $scan->anonymous_id }}</td><td>{{ $scan->process_seconds }} dtk</td><td>Plak {{ $scan->plaque }}% · Debris {{ $scan->debris }}%</td><td>{{ $scan->status }}</td></tr>@endforeach</tbody></table></section>
@endif
@endsection
