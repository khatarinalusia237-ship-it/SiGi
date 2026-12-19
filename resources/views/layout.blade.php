<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'SiGi')</title>
    <link rel="stylesheet" href="/css/sigi.css">
</head>
<body class="{{ request()->is('scanner','mapping','education') ? 'phone-app' : '' }} {{ request()->is('education') ? 'education-app' : '' }} {{ request()->is('home/user','progress','shop','orders','orders/*','checkout','payment','notifications','profile','support') ? 'portal-page' : '' }} {{ request()->is('admin','admin/*') ? 'admin-route' : '' }}">
    <header class="topbar">
        <a class="brand" href="/"><span class="brand-mark">S</span><span>SiGi</span></a>
        <nav class="desktop-nav">
            <a href="/public-education">Edukasi</a>
            <a href="/shop">Toko</a>
            <a href="/auth" class="nav-btn">Masuk / Daftar</a>
        </nav>
        <button class="menu-btn" onclick="document.querySelector('.mobile-nav').classList.toggle('open')" aria-label="Menu">☰</button>
    </header>
    <nav class="mobile-nav">
        <a href="/public-education">Edukasi</a>
        <a href="/shop">Toko</a>
        <a href="/auth">Masuk / Daftar</a>
    </nav>
    @yield('content')
    @yield('bottomnav')
    <footer>SiGi · Media penunjang & edukasi — bukan diagnosis klinis.</footer>
</body>
</html>
