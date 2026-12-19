@extends('layout')
@section('title','Scanner — SiGi')
@section('content')
<main class="page">
    <div class="page-head"><div><span class="eyebrow">Scanner Plak IoT</span><h1>Ambil foto rongga mulut</h1></div><span class="status-pill">● Perangkat belum terhubung</span></div>
    <div class="scanner-shell">
        <div>
            <div class="tabs-small"><button class="active">Upper</button><button>Lower</button></div>
            <div class="camera" style="margin-top:12px">Kamera / unggah foto manual</div>
            <input type="file" accept="image/*" capture="environment" style="margin-top:12px;width:100%">
        </div>
        <div class="card"><h3>Hasil awal</h3><p>Hubungkan kamera atau unggah foto untuk simulasi hasil.</p><a class="btn primary" href="/mapping">Lihat Mapping</a></div>
    </div>
</main>
@endsection
