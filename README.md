# Website Desa Marga Mulya

Website resmi Desa Marga Mulya, Kecamatan Mauk, Kabupaten Tangerang, Banten, dengan CMS.
Dibangun dengan **HTML, CSS, JavaScript, PHP 8.2+, dan MySQL**, tanpa framework, dan siap di-deploy ke **Vercel**.

## Halaman publik (8 dari batas 10)
| URL | Halaman |
|---|---|
| `/` | Beranda: hero glassmorphism, berita, statistik, galeri, peta satelit, APBDes |
| `/profil` | Profil: sejarah, visi misi, wilayah, struktur pemerintahan |
| `/informasi` | Informasi Desa: data A–F sesuai struktur panitia + peta |
| `/berita`, `/berita/{slug}` | Berita & pengumuman (filter, cari, halaman detail) |
| `/galeri` | Galeri foto & video dengan lightbox |
| `/kontak` | Kontak + formulir pesan |
| `/lapor` | Lapor Darurat: kamera, watermark waktu & GPS, lacak tiket |

CMS ada di `/admin` dan tidak dihitung ke batas halaman. Isinya: dashboard, profil & pengaturan, Data Desa (A–E), aparatur, berita, agenda, galeri, APBDes, titik peta, laporan warga, pesan, dan akun.
**Semua konten diambil dari database**, tidak ada yang hardcoded.

## Menjalankan di lokal (XAMPP)
1. Nyalakan MySQL dari XAMPP Control Panel.
2. Salin `.env.example` menjadi `.env`, lalu isi `APP_SECRET` dan `ADMIN_PASSWORD`.
3. Buat tabel & data awal:
   ```
   C:\xampp\php\php.exe database\install.php
   ```
   Gunakan `--fresh` untuk mengulang dari nol.
4. Jalankan server:
   ```
   C:\xampp\php\php.exe -S localhost:8000 router.php
   ```
5. Buka http://localhost:8000 dan masuk ke http://localhost:8000/admin dengan `ADMIN_EMAIL` / `ADMIN_PASSWORD` dari `.env`.

## Deploy ke Vercel
Langkah lengkap untuk tim ada di **[DEPLOY.md](DEPLOY.md)**. Ringkasnya:
Vercel tidak menyediakan MySQL. Gunakan layanan MySQL cloud (pilih region Singapura agar dekat dengan fungsi Vercel `sin1`). Catatan: free tier Aiven for MySQL sudah ditutup untuk layanan baru sejak 6 November 2026.
1. Buat database MySQL cloud, lalu jalankan `php database/install.php` dari laptop dengan `.env` yang mengarah ke database cloud tersebut.
2. Push repo ini ke GitHub, lalu import di vercel.com. `vercel.json` sudah memakai runtime komunitas `vercel-php`.
   Cek versi terbarunya di https://github.com/vercel-community/php.
3. Isi Environment Variables di Vercel:
   - `APP_ENV=production`
   - `APP_SECRET`
   - `DB_HOST`, `DB_PORT`, `DB_NAME`, `DB_USER`, `DB_PASS`
   - `DB_SSL_CA=/etc/pki/tls/certs/ca-bundle.crt`
   - `GOOGLE_MAPS_KEY` (opsional)
4. Deploy.

Catatan teknis:
- Semua foto (berita, galeri, laporan) disimpan di tabel `media`, karena filesystem Vercel bersifat sementara. Foto laporan dikompres di browser (maks. 1600 px) agar di bawah batas upload 4,5 MB.
- Login memakai cookie bertanda tangan HMAC, bukan session file, sehingga aman untuk serverless.
- Kamera & GPS di halaman `/lapor` hanya berfungsi lewat HTTPS. Vercel otomatis memakai HTTPS; `localhost` juga diizinkan.

## Peta
- **Tanpa API key:** Leaflet + citra satelit Esri (gratis) dengan mode miring “3D” berbasis CSS.
- **Dengan `GOOGLE_MAPS_KEY`:** Google Maps satelit dengan kemiringan 45°. Butuh akun billing Google Cloud, tetapi ada kuota gratis bulanan. Tampilan 3D fotorealistik kemungkinan belum tersedia untuk wilayah Mauk.

## Data
Data dari sumber publik:
- BPS Kecamatan Mauk Dalam Angka 2025: luas 6,14 km², penduduk 8.449 jiwa
- Wikipedia: kode wilayah, 5 RW / 25 RT, 6 aparat desa
- Google Maps: alamat & telepon kantor desa

Selain itu masih **angka contoh** (`is_sample = 1`) dan diberi label “contoh” di website. Ganti lewat **CMS → Data Desa** setelah data resmi dari panitia tersedia.
Logo yang dipakai adalah lambang Kabupaten Tangerang (`public/assets/img/logo.png`).
