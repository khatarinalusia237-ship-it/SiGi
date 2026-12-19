@extends('layout')
@section('title',($scan ? 'Edit' : 'Tambah').' Monitoring Scan — Admin SiGi')
@section('content')
<main class="admin-platform">
    <aside class="admin-platform-sidebar"><a class="admin-brand" href="/admin"><span>▣</span><div><b>SiGi Admin</b><small>Pusat Kendali & PKM-KC</small></div></a><nav><a href="/admin/scans">← Kembali ke Monitoring Scan</a></nav></aside>
    <section class="admin-platform-main">
        <header class="admin-page-head"><div><h1>{{ $scan ? 'Edit' : 'Tambah' }} Monitoring Scan</h1><p>Gunakan kode anonim; jangan masukkan nama/identitas medis langsung.</p></div></header>
        @if($errors->any())<div class="admin-error">{{ $errors->first() }}</div>@endif
        <form class="admin-form-card" method="POST" action="{{ $scan ? '/admin/scans/'.$scan->id : '/admin/scans' }}">@csrf @if($scan) @method('PUT') @endif
            <div class="form-grid">
                <label>ID Anonim<input name="anonymous_id" value="{{ old('anonymous_id',$scan->anonymous_id ?? '') }}" required></label>
                <label>Kode Profil Binaan<input name="profile_code" value="{{ old('profile_code',$scan->profile_code ?? '') }}" placeholder="ID-SLB-01"></label>
                <label>Nama Tampilan Anonim<input name="profile_label" value="{{ old('profile_label',$scan->profile_label ?? '') }}" placeholder="Anak A.R."></label>
                <label>Waktu Proses (detik)<input type="number" step="0.1" name="process_seconds" value="{{ old('process_seconds',$scan->process_seconds ?? '') }}" required></label>
                <label>Plak (%)<input type="number" name="plaque" value="{{ old('plaque',$scan->plaque ?? '') }}" required></label>
                <label>Debris (%)<input type="number" name="debris" value="{{ old('debris',$scan->debris ?? '') }}" required></label>
                <label>Gingiva (%)<input type="number" name="gingiva" value="{{ old('gingiva',$scan->gingiva ?? '') }}" required></label>
                <label>Kualitas<select name="quality"><option {{ old('quality',$scan->quality ?? '') === 'Jelas' ? 'selected':'' }}>Jelas</option><option {{ old('quality',$scan->quality ?? '') === 'Buram' ? 'selected':'' }}>Buram</option><option {{ old('quality',$scan->quality ?? '') === 'Gagal Dipindai' ? 'selected':'' }}>Gagal Dipindai</option></select></label>
                <label>Status<select name="status"><option {{ old('status',$scan->status ?? '') === 'Validasi Lolos' ? 'selected':'' }}>Validasi Lolos</option><option {{ old('status',$scan->status ?? '') === 'Perlu Pemeriksaan' ? 'selected':'' }}>Perlu Pemeriksaan</option><option {{ old('status',$scan->status ?? '') === 'Flag Buram' ? 'selected':'' }}>Flag Buram</option></select></label>
            </div>
            <label>Catatan Edukasi<textarea name="note" rows="4">{{ old('note',$scan->note ?? '') }}</textarea></label>
            <div class="form-actions"><button class="admin-action">Simpan</button><a class="care-secondary" href="/admin/scans">Batal</a></div>
        </form>
    </section>
</main>
@endsection
