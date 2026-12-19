@extends('care-layout')
@section('title','Checklist Kebiasaan — SiGi')
@section('content')
<header class="care-header"><div><h1>Checklist Kebiasaan Rongga Mulut</h1><p>Catat rutinitas dan respons anak untuk pendampingan harian.</p></div><select class="care-select"><option>Anak A.R. (ID-SLB-01)</option></select></header>
<div class="habit-stat-grid"><article class="mint"><small>Keptuhan Minggu Ini</small><b>86%</b><span>12 dari 14 sesi tercatat tepat waktu</span></article><article class="sky"><small>Pasta Gigi Fluoride</small><b>100%</b><span>Takaran & aplikasi telah diperiksa</span></article><article class="peach"><small>Durasi Sikatan Rata-Rata</small><b>2:05</b><span>Menit per sesi dengan timer audio</span></article></div>
<div class="habit-layout">
    <section class="care-panel"><h2>Jadwal Hari Ini · 19 Des 2026</h2>
        <label class="habit-task done"><input type="checkbox" checked><span><b>Sikat Gigi Pagi Setelah Sarapan</b><small>Gerakan pendamping visual & sikat lembut · 07:15 WIB</small></span></label>
        <label class="habit-task done"><input type="checkbox" checked><span><b>Bilas Air / Pasta Gigi Fluoride</b><small>Disikat & didampingi; tidak menelan pasta</small></span></label>
        <label class="habit-task"><input type="checkbox"><span><b>Scan Ulang H+3 Bersama Pendamping</b><small>Ambil foto gigi atas & bawah · 14:00 WIB</small></span></label>
        <label class="habit-task"><input type="checkbox"><span><b>Sikat Gigi Malam Sebelum Tidur</b><small>Pastikan pasta fluoride digunakan · 20:00 WIB</small></span></label>
    </section>
    <section class="care-panel"><h2>Rekap Mingguan</h2><div class="week-list"><div><span>Senin, 14 Des</span><b>Pagi ✓ · Malam ✓</b></div><div><span>Selasa, 15 Des</span><b>Pagi ✓ · Malam ✓</b></div><div><span>Rabu, 16 Des</span><b>Pagi ✓ · Malam —</b></div><div><span>Kamis, 17 Des</span><b>Pagi ✓ · Malam ✓</b></div><div><span>Jumat, 18 Des</span><b>Pagi ✓ · Malam ✓</b></div></div></section>
</div>
@endsection
