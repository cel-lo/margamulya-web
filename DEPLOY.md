# Panduan Deploy ke Vercel

Panduan ini untuk anggota tim yang men-deploy website. Semua kode, skema, dan data awal sudah ada di repo ini.
**Tidak perlu file database tambahan**, dan rahasia (kata sandi, kunci) tidak pernah disimpan di repo.

## 0. Yang perlu disiapkan
- Akun **GitHub** (sudah jadi collaborator repo ini) dan akun **Vercel** (daftar pakai GitHub, paket Hobby).
- **PHP 8.2+** dengan ekstensi `pdo_mysql` di laptop, hanya untuk mengisi database sekali. Paling gampang: XAMPP (`C:\xampp\php\php.exe`).
- Salinan repo ini di laptop (GitHub Desktop → Clone, atau `git clone`).

## 1. Buat database MySQL cloud
- **Wajib MySQL** (aturan lomba, dan kodenya memakai sintaks MySQL). **Jangan pakai Supabase/PostgreSQL**, karena tidak akan jalan.
- Pilih **region Singapura**, karena fungsi Vercel proyek ini berjalan di `sin1` (Singapura).
- Catat: host, port, nama database, user, password. Pakai password panjang acak, dan jangan pakai user `root` bila bisa memilih.
- Hampir semua MySQL cloud **wajib SSL**. Siapkan file CA:
  - Kalau penyedia memberi file `ca.pem`, pakai itu.
  - Kalau tidak: pakai `C:\xampp\apache\bin\curl-ca-bundle.crt` (bawaan XAMPP), atau unduh `https://curl.se/ca/cacert.pem`.

## 2. Isi database (sekali saja, dari laptop)
1. Di folder repo, buat file **`.env`** (file ini otomatis diabaikan Git, jadi aman):
   ```
   APP_ENV=local
   DB_HOST=host-dari-penyedia
   DB_PORT=port-dari-penyedia
   DB_NAME=nama-database
   DB_USER=user-database
   DB_PASS=password-database
   DB_SSL_CA=C:\xampp\apache\bin\curl-ca-bundle.crt
   ADMIN_EMAIL=admin@margamulya.desa.id
   ADMIN_PASSWORD=kata-sandi-admin-min-10-karakter
   ```
2. Jalankan dari folder repo:
   ```
   C:\xampp\php\php.exe database\install.php
   ```
   Hasil yang benar diakhiri `Selesai.`, dan sebelumnya ada `Skema siap.`, `Data awal Desa Marga Mulya dimasukkan.`, `Akun admin … dibuat.`
3. Bagikan `ADMIN_PASSWORD` ke tim lewat jalur pribadi (bukan grup, bukan GitHub).

## 3. Hubungkan ke Vercel
1. vercel.com → **Add New → Project** → pilih repo `margamulya-web` → **Import**.
2. **Framework Preset: Other.** Biarkan Build Command & Output Directory kosong (semua diatur `vercel.json`).
3. Buka **Environment Variables**, isi:

   | Nama | Nilai |
   |---|---|
   | `APP_ENV` | `production` |
   | `APP_SECRET` | teks acak panjang, buat dengan: `C:\xampp\php\php.exe -r "echo bin2hex(random_bytes(32));"` |
   | `DB_HOST`, `DB_PORT`, `DB_NAME`, `DB_USER`, `DB_PASS` | sama seperti `.env` di langkah 2 |
   | `DB_SSL_CA` | `/etc/pki/tls/certs/ca-bundle.crt` (path di server Vercel, **bukan** path Windows) |

4. Klik **Deploy**, tunggu sampai muncul tautan `https://….vercel.app`.

## 4. Cek setelah deploy
- Buka semua halaman: Beranda, Profil, Informasi, Berita (dan satu artikel), Galeri, Kontak, Lapor Darurat.
- Masuk ke `/admin` dengan `ADMIN_EMAIL` / `ADMIN_PASSWORD`, lalu coba ubah satu berita dan pastikan tampil di website.
- Ganti kata sandi admin di **Akun Saya** bila perlu (perangkat lain otomatis keluar).
- Kamera & GPS di `/lapor` hanya jalan lewat HTTPS, dan tautan Vercel sudah HTTPS.

**Kalau muncul "Database belum siap":** cek lagi nilai `DB_*` dan `DB_SSL_CA` di Vercel, lalu **Redeploy**.
**Kalau muncul "Terjadi kesalahan":** biasanya `APP_SECRET` belum diisi.

## 5. Update setelah ini
- Setiap push ke branch `main` otomatis memicu deploy ulang.
- Catatan Vercel Hobby (gratis): untuk repo **private**, deploy otomatis bisa tertahan kalau yang membuat commit bukan pemilik akun Vercel.
  Solusinya: jadikan repo public, atau pemilik akun Vercel klik **Redeploy** di dashboard.
- Perubahan database dilakukan lewat CMS (`/admin`), bukan dengan menjalankan installer lagi.
  `install.php --fresh` **menghapus semua data**, jadi jangan dijalankan di database produksi.
