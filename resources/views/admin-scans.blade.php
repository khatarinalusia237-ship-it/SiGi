@extends('layout')
@section('title','Monitoring Hasil Scan & Validasi AI — Admin SiGi')
@section('content')
<main class="admin-platform">
    <aside class="admin-platform-sidebar">
        <a class="admin-brand" href="/admin"><span>▣</span><div><b>SiGi Admin</b><small>Pusat Kendali & PKM-KC</small></div></a>
        <small class="platform-label">Platform & PKM-KC</small>
        <nav><a href="/admin">▦ <span>Dashboard Utama</span></a><a href="/admin/users">♙ <span>Pengguna & Peran</span></a><a href="/admin/devices">⌁ <span>Perangkat IoT</span></a><a class="active" href="/admin/scans">▣ <span>Hasil Scan & AI</span></a><a href="/admin/education">▤ <span>CMS Edukasi & Kuisioner</span></a><a href="/admin/reminders">✉ <span>Pengingat Email H+3</span></a><a href="/admin/analytics">⌁ <span>Analitik PKM-KC</span></a></nav>
    </aside>
    <section class="admin-platform-main">
        <header class="admin-page-head"><div><h1>Monitoring Hasil Scan & Validasi AI</h1><p>Data di halaman ini terhubung dengan profil/rekam medis pendamping. Identitas ditampilkan hanya sebagai kode anonim.</p></div><a class="admin-action" href="/admin/scans/create">＋ Tambah Monitoring Scan</a></header>
        @if(session('success'))<div class="admin-success">{{ session('success') }}</div>@endif
        <div class="admin-stat-grid">
            <article><small>Scan Hari Ini</small><b>{{ $scans->count() }}</b></article>
            <article class="sky"><small>Waktu Proses Rata-Rata</small><b>{{ number_format($scans->avg('process_seconds') ?? 0, 1) }} dtk</b></article>
            <article class="peach"><small>Butuh Pemeriksaan</small><b>{{ $scans->whereNotIn('status',['Validasi Lolos'])->count() }}</b></article>
        </div>
        <section class="admin-table-card">
            <table><thead><tr><th>ID Anonim</th><th>Profil Binaan</th><th>Waktu</th><th>Skor AI</th><th>Kualitas</th><th>Status</th><th>Aksi</th></tr></thead><tbody>
                @forelse($scans as $scan)
                    <tr><td><b>{{ $scan->anonymous_id }}</b></td><td>{{ $scan->profile_code ?: 'Belum Terkait' }}<small>{{ $scan->profile_label }}</small></td><td>{{ number_format($scan->process_seconds, 1) }} dtk</td><td>Plak {{ $scan->plaque }}% · Debris {{ $scan->debris }}% · Gingiva {{ $scan->gingiva }}%</td><td>{{ $scan->quality }}</td><td><span class="admin-pill {{ str_contains($scan->status,'Lolos') ? 'green' : 'peach' }}">{{ $scan->status }}</span></td><td class="admin-row-actions"><a href="/admin/scans/{{ $scan->id }}">Lihat</a><a href="/admin/scans/{{ $scan->id }}/edit">Edit</a><form method="POST" action="/admin/scans/{{ $scan->id }}" onsubmit="return confirm('Hapus data monitoring scan ini?')">@csrf @method('DELETE')<button type="submit">Hapus</button></form></td></tr>
                @empty
                    <tr><td colspan="7">Belum ada data. Pilih “Tambah Monitoring Scan”.</td></tr>
                @endforelse
            </tbody></table>
        </section>
    </section>
</main>
@endsection
