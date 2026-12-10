# Website Desa Marga Mulya

Website resmi Desa Marga Mulya, Kecamatan Mauk, Kabupaten Tangerang, Banten, lengkap dengan CMS untuk pengelola desa. Dibuat untuk EcoQuest Web Application di IIT Challenge 2026.

Demo: https://margamulya-web.vercel.app

## Isi website

| Alamat | Halaman |
|---|---|
| `/` | Beranda: sekilas info, agenda terdekat, berita terbaru, statistik penduduk, galeri, peta, ringkasan APBDes |
| `/profil` | Sejarah, visi dan misi, wilayah, struktur pemerintahan |
| `/informasi` | Data desa (bagian A sampai M), peta, APBDes |
| `/berita`, `/berita/{slug}` | Berita dan pengumuman, dengan filter kategori dan pencarian |
| `/umkm` | Direktori UMKM: produk, pemilik, harga, filter kategori, tombol beli via WhatsApp |
| `/galeri` | Foto dan video YouTube dengan lightbox |
| `/kontak` | Alamat kantor desa dan formulir pesan |
| `/lapor` | Lapor Darurat |

Total 9 halaman publik, di bawah batas 10 dari panitia. Halaman `/admin` tidak dihitung.

### Lapor Darurat

Warga memotret masalah di sekitarnya langsung dari kamera ponsel, misalnya lampu jalan mati, jalan berlubang, genangan, pohon tumbang, atau sampah menumpuk. Foto diberi watermark waktu (WIB) dan koordinat GPS, lalu laporan mendapat kode lacak. Petugas desa memverifikasi laporan di CMS, mengubah statusnya, dan menambah catatan. Warga memantau perkembangannya dengan kode itu. Laporan yang sedang ditangani tampil di peta desa.

### CMS (`/admin`)

Dashboard, profil dan pengaturan, data desa, aparatur, berita, agenda, galeri, UMKM, APBDes, titik peta, laporan warga, pesan masuk, dan akun. Semua konten di website diambil dari database, jadi pengelola mengubahnya lewat CMS tanpa menyentuh kode.

## Teknologi

- PHP 8.2 tanpa framework, HTML, CSS, dan JavaScript biasa
- MySQL (di produksi memakai TiDB Cloud, yang kompatibel dengan MySQL)
- Leaflet untuk peta, dengan citra satelit Esri
- Vercel untuk hosting, memakai runtime komunitas [vercel-php](https://github.com/vercel-community/php)

## Struktur folder

```
api/index.php        pintu masuk di Vercel
router.php           pintu masuk untuk server PHP lokal
app/
  bootstrap.php      konfigurasi, koneksi database, sesi, fungsi bantu
  routes.php         rute halaman publik dan API
  admin.php          rute dan logika CMS
  views/             tampilan publik, admin, dan potongan (partials)
database/
  schema.sql         14 tabel
  seed.sql           data awal
  install.php        membuat tabel, mengisi data, membuat akun admin
public/assets/       CSS, JavaScript, logo
vercel.json          pengaturan Vercel
```

## Menjalankan di komputer sendiri

Kebutuhan: PHP 8.2 atau lebih baru dengan ekstensi `pdo_mysql`, dan MySQL atau MariaDB. XAMPP sudah cukup.

1. Nyalakan MySQL (di XAMPP, tombol Start pada baris MySQL).
2. Salin `.env.example` menjadi `.env`, lalu isi `APP_SECRET` dan `ADMIN_PASSWORD`. Untuk MySQL lokal, `DB_PORT=3306` dan `DB_SSL_CA` dikosongkan.
3. Buat tabel dan data awal:
   ```
   php database/install.php
   ```
   Perintah ini membuat database kalau belum ada, lalu menjalankan semua file `database/migrate_*.sql` (aman diulang). Di database yang sudah berisi data, cukup jalankan perintah yang sama untuk menambah tabel baru seperti `businesses` (UMKM). Tambahkan `--contoh` untuk mengisi nama aparatur dan batas wilayah dengan data contoh bertanda "(contoh)"; hanya baris yang masih berisi placeholder yang diganti, jadi data yang sudah diedit di CMS aman. Jalankan dengan `--fresh` untuk menghapus semua tabel dan mengulang dari nol. Jangan pakai `--fresh` di database yang sudah berisi data.
4. Jalankan server:
   ```
   php -S localhost:8000 router.php
   ```
5. Buka http://localhost:8000. Halaman admin ada di http://localhost:8000/admin, masuk dengan `ADMIN_EMAIL` dan `ADMIN_PASSWORD` dari `.env`.

Di Windows dengan XAMPP, ganti `php` dengan `C:\xampp\php\php.exe`.

## Variabel lingkungan

| Nama | Keterangan |
|---|---|
| `APP_ENV` | `local` atau `production` |
| `APP_URL` | Alamat situs, misalnya `http://localhost:8000` |
| `APP_SECRET` | Teks acak minimal 32 karakter untuk menandatangani cookie login dan token formulir |
| `DB_HOST`, `DB_PORT`, `DB_NAME`, `DB_USER`, `DB_PASS` | Koneksi database |
| `DB_SSL_CA` | Lokasi sertifikat CA. Wajib untuk database cloud, kosongkan untuk MySQL lokal |
| `ADMIN_EMAIL`, `ADMIN_PASSWORD` | Akun admin yang dibuat oleh `install.php` |
| `GOOGLE_MAPS_KEY` | Opsional. Kosong berarti peta memakai Leaflet dan citra Esri |

## Deploy ke Vercel

Vercel tidak menyediakan MySQL, jadi database dibuat di layanan lain. Proyek ini memakai TiDB Cloud Starter (pilih jenis MySQL-compatible dan region Singapura, dekat dengan fungsi Vercel di `sin1`).

1. Buat instance TiDB, lalu salin host, port (4000), user, dan password dari tombol Connect. Izinkan akses dari semua IP di pengaturan jaringan, karena alamat IP Vercel berubah-ubah.
2. Di komputer sendiri, isi `.env` dengan data koneksi itu dan jalankan `php database/install.php` agar tabel dan data awal masuk ke TiDB. Pakai `DB_SSL_CA` yang menunjuk ke file sertifikat CA di komputermu.
3. Push repo ke GitHub, lalu impor di vercel.com dengan Framework Preset **Other**.
4. Isi Environment Variables di Vercel: `APP_ENV=production`, `APP_SECRET` (nilai baru), `DB_HOST`, `DB_PORT`, `DB_NAME`, `DB_USER`, `DB_PASS`, dan `DB_SSL_CA=/etc/pki/tls/certs/ca-bundle.crt`.
5. Klik Deploy.

Langkah lebih rinci ada di `DEPLOY.md`.

## Catatan teknis

- Semua foto (berita, galeri, laporan) disimpan di tabel `media`, karena filesystem Vercel bersifat sementara. Foto laporan dikompres di browser sebelum diunggah. Batas body request di Vercel adalah 4,5 MB.
- Login memakai cookie bertanda tangan HMAC, bukan session file, supaya cocok dengan lingkungan serverless.
- Kamera dan GPS di `/lapor` hanya berfungsi lewat HTTPS. Vercel menyediakan HTTPS, dan `localhost` juga diizinkan browser.
- Formulir memakai token CSRF, semua query memakai prepared statement, dan percobaan login dibatasi per alamat IP dan per email.

## Peta

Tanpa API key, peta memakai Leaflet dengan citra satelit Esri dan mode miring berbasis CSS. Dengan `GOOGLE_MAPS_KEY`, peta memakai Google Maps satelit dengan kemiringan 45 derajat. Google Maps butuh akun penagihan Google Cloud, meski ada kuota gratis bulanan.

## Data

Sebagian data diambil dari sumber publik:

- BPS, Kecamatan Mauk Dalam Angka 2025: luas wilayah 6,14 km² dan penduduk 8.449 jiwa
- Wikipedia: kode wilayah, 5 RW dan 25 RT, enam aparat desa
- Google Maps: alamat dan telepon kantor desa

Selebihnya adalah angka contoh dan ditandai `is_sample = 1`, dengan label "contoh" di website. Ganti lewat CMS, menu Data Desa. Logo yang dipakai sementara adalah lambang Kabupaten Tangerang (`public/assets/img/logo.png`).
