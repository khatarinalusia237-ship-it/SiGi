<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title','SiGi Pendamping')</title>
    <link rel="stylesheet" href="/css/sigi.css">
</head>
<body class="care-app">
<div class="care-shell">
    <aside class="care-sidebar">
        <a class="care-brand" href="/medical-record"><span>▣</span><div><b>SiGi Pendamping</b><small>Rekam Edukasi Rongga Mulut</small></div></a>
        <nav>
            <a class="{{ request()->is('medical-record') ? 'active' : '' }}" href="/medical-record">⌂ <span>Ringkasan</span></a>
            <a class="{{ request()->is('medical-record/scans') ? 'active' : '' }}" href="/medical-record/scans">▦ <span>Riwayat Scan</span></a>
            <a class="{{ request()->is('medical-record/profiles') ? 'active' : '' }}" href="/medical-record/profiles">♟ <span>Profil Binaan</span></a>
            <a class="{{ request()->is('medical-record/habits') ? 'active' : '' }}" href="/medical-record/habits">✓ <span>Checklist Kebiasaan</span></a>
            <a class="{{ request()->is('medical-record/education') ? 'active' : '' }}" href="/medical-record/education">▤ <span>Panduan Edukasi</span></a>
            <a class="{{ request()->is('medical-record/reports') ? 'active' : '' }}" href="/medical-record/reports">▥ <span>Laporan Berkala</span></a>
            <a class="{{ request()->is('medical-record/privacy') ? 'active' : '' }}" href="/medical-record/privacy">♙ <span>Kontrol Privasi</span></a>
        </nav>
        <div class="care-account">SLB Harapan Bangsa<br><small>Pengguna: Ibu Ratna W.</small></div>
    </aside>
    <main class="care-main">
        @yield('content')
        <footer class="care-footer">Media penunjang & edukasi kesehatan rongga mulut — bukan diagnosis klinis.</footer>
    </main>
</div>
<nav class="care-mobile-nav">
    <a href="/medical-record">⌂<small>Ringkasan</small></a>
    <a href="/medical-record/profiles">♟<small>Profil</small></a>
    <a href="/medical-record/habits">✓<small>Checklist</small></a>
    <a href="/medical-record/privacy">♙<small>Privasi</small></a>
</nav>
</body>
</html>
