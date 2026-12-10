-- Migrasi: teks kartu "Potensi Desa" di beranda (bisa diubah di CMS > Profil & Pengaturan)
-- Aman diulang: INSERT IGNORE tidak menimpa teks yang sudah diedit di CMS.
-- Teks pantai, tambak, dan UMKM hanya memakai fakta dari profil desa (sumber publik).
-- Teks olahan hasil laut menyebut produk dari data contoh, jadi ditandai "(contoh)".
SET NAMES utf8mb4;

INSERT IGNORE INTO settings (k, v) VALUES
('potensi_pantai', 'Pantai Pasir Putih Madatho di pesisir utara menjadi salah satu tujuan wisata desa.'),
('potensi_tambak', 'Tambak dan empang warga menopang penghidupan keluarga di desa pesisir ini.'),
('potensi_olahan', 'Ikan asin, kerupuk ikan, dan terasi olahan warga dari hasil tangkapan nelayan (contoh).'),
('potensi_umkm', 'Temukan produk usaha warga dan pesan langsung ke penjual lewat WhatsApp.');
