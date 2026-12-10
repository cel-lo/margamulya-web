-- Skema database Website Desa Marga Mulya (MySQL 8 / MariaDB 10.4+)
SET NAMES utf8mb4;

CREATE TABLE IF NOT EXISTS settings (
  k VARCHAR(64) PRIMARY KEY,
  v TEXT NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS users (
  id INT AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(100) NOT NULL,
  email VARCHAR(150) NOT NULL UNIQUE,
  password_hash VARCHAR(255) NOT NULL,
  created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Semua file (foto berita, galeri, laporan) disimpan di DB agar aman di Vercel (filesystem sementara)
CREATE TABLE IF NOT EXISTS media (
  id INT AUTO_INCREMENT PRIMARY KEY,
  mime VARCHAR(40) NOT NULL,
  size INT NOT NULL,
  data LONGBLOB NOT NULL,
  created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS aparatur (
  id INT AUTO_INCREMENT PRIMARY KEY,
  nama VARCHAR(120) NOT NULL,
  jabatan VARCHAR(120) NOT NULL,
  baris TINYINT NOT NULL DEFAULT 3,       -- baris di bagan struktur (1 = Kepala Desa)
  urutan INT NOT NULL DEFAULT 0,
  foto_id INT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Data desa sesuai struktur panitia (A-F). value = angka, text_value = isian teks (mis. batas wilayah)
CREATE TABLE IF NOT EXISTS data_items (
  id INT AUTO_INCREMENT PRIMARY KEY,
  section CHAR(1) NOT NULL,
  grp VARCHAR(60) NOT NULL,
  label VARCHAR(120) NOT NULL,
  value DECIMAL(16,2) NULL,
  text_value VARCHAR(200) NULL,
  unit VARCHAR(30) NOT NULL DEFAULT '',
  is_sample TINYINT(1) NOT NULL DEFAULT 1,
  urutan INT NOT NULL DEFAULT 0,
  KEY idx_sec (section, grp, urutan)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS posts (
  id INT AUTO_INCREMENT PRIMARY KEY,
  slug VARCHAR(160) NOT NULL UNIQUE,
  title VARCHAR(200) NOT NULL,
  category VARCHAR(20) NOT NULL DEFAULT 'berita',   -- berita | pengumuman | laporan
  excerpt VARCHAR(300) NOT NULL DEFAULT '',
  body MEDIUMTEXT NOT NULL,
  cover_id INT NULL,
  status VARCHAR(10) NOT NULL DEFAULT 'terbit',     -- terbit | draf
  views INT NOT NULL DEFAULT 0,
  published_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  KEY idx_pub (status, published_at)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS agenda (
  id INT AUTO_INCREMENT PRIMARY KEY,
  judul VARCHAR(160) NOT NULL,
  tanggal DATE NOT NULL,
  waktu VARCHAR(40) NOT NULL DEFAULT '',
  lokasi VARCHAR(160) NOT NULL DEFAULT ''
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS gallery (
  id INT AUTO_INCREMENT PRIMARY KEY,
  judul VARCHAR(160) NOT NULL,
  album VARCHAR(60) NOT NULL DEFAULT 'Kegiatan Desa',
  tipe VARCHAR(10) NOT NULL DEFAULT 'foto',          -- foto | video
  media_id INT NULL,
  video_url VARCHAR(255) NOT NULL DEFAULT '',
  created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS places (
  id INT AUTO_INCREMENT PRIMARY KEY,
  nama VARCHAR(120) NOT NULL,
  jenis VARCHAR(40) NOT NULL DEFAULT 'fasilitas',
  lat DECIMAL(10,7) NOT NULL,
  lng DECIMAL(10,7) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS apbdes (
  id INT AUTO_INCREMENT PRIMARY KEY,
  tahun SMALLINT NOT NULL,
  jenis VARCHAR(20) NOT NULL,                        -- Pendapatan | Belanja | Pembiayaan
  anggaran BIGINT NOT NULL DEFAULT 0,
  realisasi BIGINT NOT NULL DEFAULT 0,
  is_sample TINYINT(1) NOT NULL DEFAULT 1
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS reports (
  id INT AUTO_INCREMENT PRIMARY KEY,
  kode VARCHAR(20) NOT NULL UNIQUE,
  kategori VARCHAR(60) NOT NULL,
  keterangan TEXT NOT NULL,
  urgensi VARCHAR(10) NOT NULL DEFAULT 'sedang',     -- rendah | sedang | mendesak
  lat DECIMAL(10,7) NULL,
  lng DECIMAL(10,7) NULL,
  accuracy INT NULL,
  rw VARCHAR(10) NOT NULL DEFAULT '',
  rt VARCHAR(10) NOT NULL DEFAULT '',
  patokan VARCHAR(160) NOT NULL DEFAULT '',
  kontak VARCHAR(120) NOT NULL DEFAULT '',           -- tidak pernah ditampilkan ke publik
  foto_id INT NULL,
  sumber_foto VARCHAR(10) NOT NULL DEFAULT 'kamera', -- kamera | galeri
  client_time DATETIME NULL,
  server_time DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  ip_hash CHAR(64) NOT NULL DEFAULT '',
  status VARCHAR(12) NOT NULL DEFAULT 'baru',        -- baru | diverifikasi | diproses | selesai | ditolak
  petugas VARCHAR(80) NOT NULL DEFAULT '',
  catatan TEXT NULL,
  updated_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  KEY idx_status (status, server_time)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS report_logs (
  id INT AUTO_INCREMENT PRIMARY KEY,
  report_id INT NOT NULL,
  status VARCHAR(12) NOT NULL,
  catatan VARCHAR(255) NOT NULL DEFAULT '',
  created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  KEY idx_r (report_id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS messages (
  id INT AUTO_INCREMENT PRIMARY KEY,
  nama VARCHAR(120) NOT NULL,
  kontak VARCHAR(120) NOT NULL DEFAULT '',
  kategori VARCHAR(30) NOT NULL DEFAULT 'Pertanyaan',
  isi TEXT NOT NULL,
  is_read TINYINT(1) NOT NULL DEFAULT 0,
  created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Direktori UMKM warga (halaman /umkm). harga dalam rupiah utuh; whatsapp dinormalkan ke 628xx
CREATE TABLE IF NOT EXISTS businesses (
  id INT AUTO_INCREMENT PRIMARY KEY,
  nama_usaha VARCHAR(120) NOT NULL,
  pemilik VARCHAR(100) NOT NULL,
  kategori VARCHAR(40) NOT NULL,
  produk VARCHAR(120) NOT NULL,
  deskripsi VARCHAR(500) NOT NULL DEFAULT '',
  harga BIGINT UNSIGNED NOT NULL DEFAULT 0,
  satuan VARCHAR(40) NOT NULL DEFAULT '',
  whatsapp VARCHAR(16) NOT NULL DEFAULT '',
  alamat VARCHAR(160) NOT NULL DEFAULT '',
  foto_id INT NULL,
  status VARCHAR(10) NOT NULL DEFAULT 'terbit',      -- terbit | draf
  is_sample TINYINT(1) NOT NULL DEFAULT 0,
  urutan INT NOT NULL DEFAULT 0,
  created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  KEY idx_pub (status, kategori, urutan)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Pembatas percobaan (login gagal, kirim pesan) per IP/email; k = sha256 dari kunci
CREATE TABLE IF NOT EXISTS throttle (
  id INT AUTO_INCREMENT PRIMARY KEY,
  k CHAR(64) NOT NULL,
  created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  KEY idx_k (k, created_at)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
