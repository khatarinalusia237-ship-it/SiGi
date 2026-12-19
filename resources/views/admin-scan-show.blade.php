@extends('layout')
@section('title','Detail Scan '.$scan->anonymous_id.' — Admin SiGi')
@section('content')
<main class="admin-platform"><aside class="admin-platform-sidebar"><a class="admin-brand" href="/admin"><span>▣</span><div><b>SiGi Admin</b><small>Pusat Kendali & PKM-KC</small></div></a><nav><a href="/admin/scans">← Kembali ke Monitoring Scan</a></nav></aside>
<section class="admin-platform-main"><header class="admin-page-head"><div><h1>Detail Monitoring {{ $scan->anonymous_id }}</h1><p>Profil: {{ $scan->profile_code ?: 'Belum terkait' }} · {{ $scan->profile_label ?: 'Anonim' }}</p></div><a class="admin-action" href="/admin/scans/{{ $scan->id }}/edit">Edit Data</a></header>
<div class="admin-stat-grid"><article><small>Plak</small><b>{{ $scan->plaque }}%</b></article><article class="sky"><small>Debris</small><b>{{ $scan->debris }}%</b></article><article class="peach"><small>Gingiva</small><b>{{ $scan->gingiva }}%</b></article><article><small>Waktu AI</small><b>{{ number_format($scan->process_seconds,1) }} dtk</b></article></div>
<section class="admin-form-card"><h2>Informasi Monitoring</h2><dl class="detail-list"><div><dt>Kualitas Foto</dt><dd>{{ $scan->quality }}</dd></div><div><dt>Status</dt><dd>{{ $scan->status }}</dd></div><div><dt>Catatan Edukasi</dt><dd>{{ $scan->note ?: 'Tidak ada catatan.' }}</dd></div><div><dt>Diperbarui</dt><dd>{{ $scan->updated_at }}</dd></div></dl></section></section></main>
@endsection
