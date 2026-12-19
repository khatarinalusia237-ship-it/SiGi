# SiGi

SiGi adalah MVP website Laravel untuk edukasi kesehatan rongga mulut dan pemantauan plak.

## Jalankan

1. Aktifkan Apache dan MySQL di XAMPP.
2. Pastikan database `sigi` tersedia (phpMyAdmin atau `CREATE DATABASE sigi;`).
3. Masuk ke folder aplikasi:

   ```powershell
   cd C:\Users\ASUS\SiGi\sigi-app
   ```

4. Pastikan [`.env`](sigi-app/.env) memakai database MySQL `sigi`, lalu jalankan:

   ```powershell
   php artisan migrate --force
   php artisan serve --host=127.0.0.1 --port=8000
   ```

5. Buka `http://127.0.0.1:8000`.

## Catatan

- MVP ini mencakup landing publik, registrasi/login, beranda, edukasi, scanner, mapping, progress, rekam edukasi, katalog, profil, bantuan, dan admin ringkas.
- Deteksi AI, koneksi perangkat IoT nyata, pembayaran, pengiriman/peta, PDF, reminder email, dan seluruh CMS admin membutuhkan integrasi/implementasi lanjutan.
- Konten SiGi adalah media penunjang dan edukasi, bukan diagnosis klinis.
