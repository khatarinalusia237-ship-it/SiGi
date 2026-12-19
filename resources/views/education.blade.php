@extends('layout')
@section('title','Dental Edukasi Personal — SiGi')
@section('content')
<div class="education-shell">
    <aside class="education-sidebar">
        <a class="portal-brand" href="/"><span>S</span><div><b>SiGi</b><small>Portal Pengguna</small></div></a>
        <nav>
            <a href="/home/user">⌂ <span>Beranda</span></a>
            <a href="/scanner">▦ <span>Scanner & Mapping</span></a>
            <a class="active" href="/education">◉ <span>Edukasi Personal</span></a>
            <a href="/progress">⌁ <span>Progress Report H+3</span></a>
            <a href="/shop">♙ <span>Toko Alat SiGi</span></a>
            <a href="/orders">▱ <span>Pesanan & Lacak</span></a>
            <a href="/profile">♙ <span>Profil & Bantuan</span></a>
        </nav>
        <button class="voice-toggle">◉ Aktifkan Voice-Over</button>
    </aside>
    <main class="education-main">
        <header class="education-header"><div><p>PANDUAN / PERAWATAN HARIAN</p><h1>Dental Edukasi Personal</h1><span>Materi video, jadwal kebiasaan 2× sehari, dan rubrik “Tahukah Kamu?”.</span></div></header>
        <div class="education-grid player-layout">
            <article class="education-feature video-feature">
                <div class="youtube-player" id="educationPlayer">
                    <video id="educationVideo" preload="metadata" poster="/images/plaquescan-device.png">
                        Browser Anda tidak mendukung pemutar video.
                    </video>
                    <div class="video-unavailable" id="videoUnavailable">
                        <div class="video-placeholder-art">🪥 🦷</div>
                        <strong>Video edukasi SiGi</strong>
                        <span>Tambahkan file video MP4 ke public/media untuk memutar konten lengkap.</span>
                    </div>
                    <div class="player-top"><span>REKOMENDASI HASIL SCAN · PLAK 18%</span><button id="theaterBtn" title="Mode layar lebar">↗</button></div>
                    <div class="player-controls">
                        <div class="timeline"><input id="progressInput" type="range" min="0" max="100" value="0" aria-label="Timeline video"></div>
                        <div class="control-row">
                            <div class="control-left">
                                <button id="playBtn" aria-label="Putar">▶</button>
                                <button id="volumeBtn" aria-label="Volume">🔊</button>
                                <span id="timeLabel">0:00 / 0:00</span>
                            </div>
                            <div class="control-right">
                                <div class="settings">
                                    <button id="ccBtn" aria-label="Subtitle">CC</button>
                                    <button id="settingsBtn">⚙</button>
                                    <div class="settings-menu" id="settingsMenu">
                                        <label>Kualitas
                                            <select id="qualitySelect">
                                                <option value="1080">1080p</option>
                                                <option value="720">720p</option>
                                                <option value="480">480p</option>
                                                <option value="360">360p</option>
                                            </select>
                                        </label>
                                        <label>Bahasa subtitle
                                            <select id="languageSelect">
                                                <option value="id">Indonesia</option>
                                                <option value="en">English</option>
                                                <option value="zh">中文 (Mandarin)</option>
                                                <option value="zh-tw">中文 (Taiwan)</option>
                                                <option value="hi">हिन्दी (Hindi)</option>
                                                <option value="es">Español</option>
                                                <option value="fr">Français</option>
                                                <option value="ar">العربية</option>
                                                <option value="pt">Português</option>
                                                <option value="ru">Русский</option>
                                                <option value="ja">日本語</option>
                                                <option value="ko">한국어</option>
                                                <option value="de">Deutsch</option>
                                                <option value="it">Italiano</option>
                                                <option value="tr">Türkçe</option>
                                                <option value="nl">Nederlands</option>
                                                <option value="pl">Polski</option>
                                                <option value="uk">Українська</option>
                                                <option value="vi">Tiếng Việt</option>
                                                <option value="th">ไทย</option>
                                                <option value="fa">فارسی</option>
                                                <option value="sw">Kiswahili</option>
                                                <option value="bn">বাংলা</option>
                                                <option value="ta">தமிழ்</option>
                                                <option value="te">తెలుగు</option>
                                                <option value="ur">اردو</option>
                                            </select>
                                        </label>
                                        <small>Daftar bahasa utama dunia tersedia di UI. Terjemahan seluruh bahasa memerlukan sumber subtitle/asisten terjemahan API.</small>
                                    </div>
                                </div>
                                <button id="fullscreenBtn" aria-label="Layar penuh">⛶</button>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="education-feature-copy">
                    <small>Teknik menyikat gigi lembut untuk area plak 18%</small>
                    <h2>Teknik Menyikat Gigi untuk Area Plak</h2>
                    <p>Gunakan gerakan lembut sekitar 2 menit. Subtitle dan kualitas dapat diatur melalui tombol CC dan ⚙ pada pemutar.</p>
                </div>
            </article>
            <aside class="education-side">
                <article class="habit-card"><h2>Jadwal Kebiasaan 2× Sehari</h2><div><span>Pagi (2 menit)</span><b>06:30–07:15</b></div><div><span>Malam (2 menit)</span><b>20:30–21:15</b></div></article>
                <article class="fact-card"><h2>💡 Tahukah Kamu?</h2><p>Plak yang tidak dibersihkan dapat mengeras menjadi karang gigi dan perlu bantuan tenaga kesehatan.</p></article>
            </aside>
        </div>
    </main>
</div>
<nav class="portal-mobile-nav education-mobile-nav"><a href="/home/user">⌂<small>Beranda</small></a><a href="/scanner">▦<small>Scanner</small></a><a class="active" href="/education">◉<small>Edukasi</small></a><a href="/shop">♙<small>Toko</small></a></nav>
<script>
const player=document.getElementById('educationPlayer'),video=document.getElementById('educationVideo'),play=document.getElementById('playBtn'),progress=document.getElementById('progressInput'),time=document.getElementById('timeLabel'),settings=document.getElementById('settingsBtn'),menu=document.getElementById('settingsMenu'),unavailable=document.getElementById('videoUnavailable');
unavailable.classList.add('show');
function format(s){s=isFinite(s)?Math.floor(s):0;return Math.floor(s/60)+':'+String(s%60).padStart(2,'0')}
play.onclick=()=>{if(video.paused){video.play().catch(()=>{unavailable.classList.add('show')})}else video.pause()};
video.onplay=()=>play.textContent='Ⅱ';video.onpause=()=>play.textContent='▶';
video.ontimeupdate=()=>{progress.value=video.duration?video.currentTime/video.duration*100:0;time.textContent=format(video.currentTime)+' / '+format(video.duration)};
progress.oninput=()=>{if(video.duration)video.currentTime=video.duration*progress.value/100};
settings.onclick=e=>{e.stopPropagation();menu.classList.toggle('open')};
document.addEventListener('click',()=>menu.classList.remove('open'));
document.getElementById('fullscreenBtn').onclick=()=>{if(player.requestFullscreen)player.requestFullscreen()};
document.getElementById('theaterBtn').onclick=()=>player.classList.toggle('theater');
video.onerror=()=>unavailable.classList.add('show');
</script>
@endsection
