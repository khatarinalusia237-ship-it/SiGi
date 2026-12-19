<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1">
    <title>Daftar & Masuk — SiGi</title><link rel="stylesheet" href="/css/sigi.css">
</head>
<body class="auth-page">
    <header class="auth-header"><a class="brand" href="/"><span class="brand-mark">S</span><span><b>SiGi</b><small>Scanner Inovatif Gigi</small></span></a><a href="/" class="back-link">Kembali</a></header>
    <main class="auth-split">
        <section class="auth-story">
            <h1>Pantau Kesehatan Gigi dari Hari ke-1 hingga H+3</h1>
            <p>Masuk atau buat akun untuk menyimpan riwayat, menerima pengingat email, dan melihat perbandingan kondisi rongga mulut secara personal.</p>
            <div class="email-reminder">✉ <span><b>Pengingat email H+3 aktif</b><br>Bandingkan kondisi gigi hari pertama dan tiga hari kemudian.</span></div>
        </section>
        <section class="auth-panel">
            <div class="auth-tabs"><button class="active" data-tab="register">Buat Akun</button><button data-tab="login">Masuk</button></div>
            @if($errors->any())<div class="error">{{ $errors->first() }}</div>@endif
            <form id="register" method="POST" action="/register">
                @csrf
                <h2>Daftar Akun SiGi</h2>
                <p>Pilih peran sesuai kebutuhan Anda.</p>
                <label>Peran Pengguna<select name="role"><option value="Pengguna Umum">Pengguna Umum (Anak, Dewasa, Lansia)</option><option>Pendamping Disabilitas</option><option>Dokter Perintis</option></select></label>
                <label>Nama<input name="name" required></label>
                <label>Email Aktif<input type="email" name="email" placeholder="nama@email.com" required></label>
                <label>Kata Sandi<input type="password" name="password" minlength="8" placeholder="Minimal 8 karakter" required></label>
                <label>Ulangi Kata Sandi<input type="password" name="password_confirmation" minlength="8" required></label>
                <label class="consent"><input type="checkbox" name="privacy_consent" value="1" required><span><b>Saya menyetujui kebijakan privasi SiGi.</b><br>Data hanya digunakan untuk pemantauan kebersihan rongga mulut dan edukasi, bukan diagnosis klinis.</span></label>
                <button class="btn primary wide">Daftar & Aktifkan Pengingat H+3</button>
            </form>
            <form id="login" class="hidden" method="POST" action="/login">
                @csrf
                <h2>Masuk ke SiGi</h2><p>Gunakan email dan kata sandi akun Anda.</p>
                <label>Email Aktif<input type="email" name="email" required></label>
                <label>Kata Sandi<input type="password" name="password" required></label>
                <button class="btn primary wide">Masuk</button>
            </form>
        </section>
    </main>
    <script>
    document.querySelectorAll('.auth-tabs button').forEach(b=>b.onclick=()=>{document.querySelectorAll('.auth-tabs button').forEach(x=>x.classList.remove('active'));b.classList.add('active');document.querySelectorAll('.auth-panel form').forEach(f=>f.classList.add('hidden'));document.getElementById(b.dataset.tab).classList.remove('hidden')});
    </script>
</body>
</html>
