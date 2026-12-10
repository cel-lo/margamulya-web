-- Isi data CONTOH untuk aparatur dan batas wilayah di database yang sudah berjalan.
-- Hanya dijalankan dengan: php database/install.php --contoh
-- Aman diulang: hanya baris yang MASIH berisi teks placeholder yang diubah.
-- Baris yang sudah diedit lewat CMS tidak tersentuh, karena tidak cocok dengan placeholder.
SET NAMES utf8mb4;

UPDATE aparatur SET nama = 'Ahmad Fauzi (contoh)' WHERE jabatan = 'Kepala Desa' AND nama IN ('Nama Kepala Desa', 'Nama Sekretaris', 'Nama Aparatur');
UPDATE aparatur SET nama = 'Siti Rahmawati (contoh)' WHERE jabatan = 'Sekretaris Desa' AND nama IN ('Nama Kepala Desa', 'Nama Sekretaris', 'Nama Aparatur');
UPDATE aparatur SET nama = 'Dedi Kurniawan (contoh)' WHERE jabatan = 'Kaur Keuangan' AND nama IN ('Nama Kepala Desa', 'Nama Sekretaris', 'Nama Aparatur');
UPDATE aparatur SET nama = 'Nur Aisyah (contoh)' WHERE jabatan = 'Kaur Umum & Perencanaan' AND nama IN ('Nama Kepala Desa', 'Nama Sekretaris', 'Nama Aparatur');
UPDATE aparatur SET nama = 'Rudi Hartono (contoh)' WHERE jabatan = 'Kasi Pemerintahan' AND nama IN ('Nama Kepala Desa', 'Nama Sekretaris', 'Nama Aparatur');
UPDATE aparatur SET nama = 'Lilis Suryani (contoh)' WHERE jabatan = 'Kasi Kesejahteraan' AND nama IN ('Nama Kepala Desa', 'Nama Sekretaris', 'Nama Aparatur');
UPDATE aparatur SET nama = 'Agus Setiawan (contoh)' WHERE jabatan = 'Kasi Pelayanan' AND nama IN ('Nama Kepala Desa', 'Nama Sekretaris', 'Nama Aparatur');

UPDATE data_items SET text_value = 'Laut Jawa (contoh)' WHERE section = 'A' AND grp = 'batas' AND label = 'Utara' AND text_value = 'Menunggu data desa';
UPDATE data_items SET text_value = 'Desa Tanjung Anom (contoh)' WHERE section = 'A' AND grp = 'batas' AND label = 'Timur' AND text_value = 'Menunggu data desa';
UPDATE data_items SET text_value = 'Desa Jati Waringin (contoh)' WHERE section = 'A' AND grp = 'batas' AND label = 'Selatan' AND text_value = 'Menunggu data desa';
UPDATE data_items SET text_value = 'Desa Ketapang (contoh)' WHERE section = 'A' AND grp = 'batas' AND label = 'Barat' AND text_value = 'Menunggu data desa';
