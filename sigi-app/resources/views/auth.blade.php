@extends('layout')
@section('title', 'Masuk & Daftar — SiGi')
@section('content')
<main class="auth-wrap">
    <section class="auth-card">
        <div class="tabs">
            <button class="active" onclick="showAuth('login',this)">Masuk</button>
            <button onclick="showAuth('register',this)">Buat Akun</button>
        </div>
        @if($errors->any())<div class="error">{{ $errors->first() }}</div>@endif
        <form id="login" method="POST" action="/login">
            @csrf
            <h1>Selamat datang</h1>
            <label>Email<input type="email" name="email" required></label>
            <label>Password<input type="password" name="password" required></label>
            <button class="btn primary wide">Masuk</button>
        </form>
        <form id="register" class="hidden" method="POST" action="/register">
            @csrf
            <h1>Buat akun SiGi</h1>
            <label>Nama<input name="name" required></label>
            <label>Email<input type="email" name="email" required></label>
            <label>Peran<select name="role"><option>Pengguna Umum</option><option>Pendamping Disabilitas</option><option>Dokter Perintis</option></select></label>
            <label>Password<input type="password" name="password" required minlength="8"></label>
            <label>Ulangi Password<input type="password" name="password_confirmation" required></label>
            <label class="check"><input type="checkbox" name="privacy_consent" value="1" required> Saya menyetujui penggunaan data hanya untuk pemantauan edukasi dan privasi.</label>
            <button class="btn primary wide">Buat Akun</button>
        </form>
    </section>
</main>
<script>
function showAuth(id,btn){document.querySelectorAll('.tabs button').forEach(x=>x.classList.remove('active'));btn.classList.add('active');document.querySelectorAll('.auth-card form').forEach(x=>x.classList.add('hidden'));document.getElementById(id).classList.remove('hidden')}
</script>
@endsection
