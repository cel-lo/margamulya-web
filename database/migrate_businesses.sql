-- Migrasi: direktori UMKM (tabel businesses + 6 usaha contoh)
-- Aman dijalankan berulang kali. Usaha contoh hanya dimasukkan sekali (ditandai di settings),
-- jadi contoh yang sudah dihapus admin tidak muncul lagi saat install.php dijalankan ulang.
-- Nomor WhatsApp contoh sengaja dikosongkan: website menampilkan tombol nonaktif "Nomor contoh".
SET NAMES utf8mb4;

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
  status VARCHAR(10) NOT NULL DEFAULT 'terbit',
  is_sample TINYINT(1) NOT NULL DEFAULT 0,
  urutan INT NOT NULL DEFAULT 0,
  created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  KEY idx_pub (status, kategori, urutan)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

INSERT INTO businesses (nama_usaha, pemilik, kategori, produk, deskripsi, harga, satuan, whatsapp, alamat, status, is_sample, urutan)
SELECT s.* FROM (
  SELECT 'Ikan Asin Jambal Roti (contoh)' AS nama_usaha, 'Kelompok Pengolah Ikan RW 01 (contoh)' AS pemilik, 'Olahan hasil laut' AS kategori,
         'Ikan asin jambal roti' AS produk, 'Dijemur alami di tepi pantai, tanpa pengawet. Cocok untuk oleh-oleh.' AS deskripsi,
         120000 AS harga, 'per kg' AS satuan, '' AS whatsapp, 'RW 01, Desa Marga Mulya' AS alamat, 'terbit' AS status, 1 AS is_sample, 1 AS urutan
  UNION ALL SELECT 'Kerupuk Ikan Tenggiri (contoh)', 'Kelompok PKK RW 02 (contoh)', 'Olahan hasil laut',
         'Kerupuk ikan tenggiri mentah', 'Kerupuk siap goreng dari ikan tenggiri hasil tangkapan nelayan desa.',
         25000, 'per bungkus 250 g', '', 'RW 02, Desa Marga Mulya', 'terbit', 1, 2
  UNION ALL SELECT 'Terasi Udang Rebon (contoh)', 'UMKM Rumahan RW 05 (contoh)', 'Olahan hasil laut',
         'Terasi udang rebon', 'Terasi tradisional dari udang rebon pesisir Mauk, aroma kuat untuk sambal.',
         20000, 'per batang 250 g', '', 'RW 05, Desa Marga Mulya', 'terbit', 1, 3
  UNION ALL SELECT 'Bandeng Presto (contoh)', 'Kelompok Pembudidaya Tambak (contoh)', 'Hasil tambak',
         'Bandeng presto duri lunak', 'Bandeng dari tambak warga, dimasak presto sampai durinya lunak.',
         35000, 'per ekor (±400 g)', '', 'RW 03, Desa Marga Mulya', 'terbit', 1, 4
  UNION ALL SELECT 'Udang Vaname Segar (contoh)', 'Kelompok Pembudidaya Tambak (contoh)', 'Hasil tambak',
         'Udang vaname segar', 'Dipanen langsung dari tambak, bisa dipesan untuk acara atau usaha kuliner.',
         75000, 'per kg', '', 'RW 03, Desa Marga Mulya', 'terbit', 1, 5
  UNION ALL SELECT 'Anyaman Pandan (contoh)', 'Pengrajin RW 04 (contoh)', 'Kerajinan',
         'Tikar anyaman pandan', 'Tikar pandan anyaman tangan, ukuran 1,5 x 2 m. Bisa pesan motif.',
         85000, 'per lembar', '', 'RW 04, Desa Marga Mulya', 'terbit', 1, 6
) s
WHERE NOT EXISTS (SELECT 1 FROM settings WHERE k = 'migrasi_umkm_contoh');

INSERT IGNORE INTO settings (k, v) VALUES ('migrasi_umkm_contoh', '1');
