-- ============================================================
-- FILE: database.sql
-- FUNGSI: Membuat database dan tabel untuk sistem stok barang
-- Cara pakai: Import file ini di phpMyAdmin
-- ============================================================

-- Buat database jika belum ada
CREATE DATABASE IF NOT EXISTS toko_elektronik;

-- Pilih database yang akan digunakan
USE toko_elektronik;

-- Hapus tabel lama jika sudah ada (agar tidak konflik saat import ulang)
DROP TABLE IF EXISTS `barang`;

-- Buat tabel barang
-- Nama kolom Kategori pakai huruf besar K sesuai database asli
CREATE TABLE `barang` (
  `idbarang`   int(11)      NOT NULL,           -- primary key, diisi otomatis
  `namabarang` varchar(50)  NOT NULL,           -- nama produk
  `Kategori`   varchar(50)  NOT NULL,           -- jenis barang (huruf K besar, sesuai asli)
  `stokbarang` int(11)      NOT NULL,           -- jumlah stok
  `keterangan` varchar(25)  NOT NULL            -- deskripsi singkat
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- Masukkan data asli (tidak dikurangi)
INSERT INTO `barang` (`idbarang`, `namabarang`, `Kategori`, `stokbarang`, `keterangan`) VALUES
(3,  'Asus VivoBook 14',       'Laptop',              5,  'bagus no minus'),
(4,  'mousepad',               'Aksesoris',           10, 'baru'),
(5,  'lampu',                  'Barang rumah tangga', 50, 'baru/garansi'),
(7,  'casing hp oppo',         'Aksesoris',           15, 'baru'),
(8,  'casing hp iphone',       'Aksesoris',           25, 'baru'),
(9,  'monitor',                'Peripheral',          13, 'baru/garansi'),
(10, 'keyboard',               'Peripheral',          20, 'baru/garansi'),
(11, 'modem',                  'Peripheral',          24, 'baru/garansi'),
(12, 'printer',                'Peripheral',          20, 'baru/garansi'),
(13, 'kipas',                  'Barang rumah tangga', 30, 'baru/garansi'),
(14, 'Acer Aspire 5',          'Laptop',              8,  'baru/garansi'),
(15, 'HP Pavilion 15',         'Laptop',              12, 'baru/garansi'),
(16, 'Lenovo IdeaPad Slim 3',  'Laptop',              15, 'baru/garansi'),
(17, 'Dell Inspiron 14',       'Laptop',              7,  'bagus no minus'),
(18, 'casing hp samsung',      'Aksesoris',           17, 'baru'),
(19, 'casing hp redmi',        'Aksesoris',           15, 'baru'),
(20, 'casing hp realme',       'Aksesoris',           14, 'baru'),
(21, 'speaker',                'Peripheral',          20, 'baru/garansi'),
(22, 'ac merek panasonic',     'Barang rumah tangga', 23, 'baru/garansi'),
(23, 'stop kontak',            'Barang rumah tangga', 24, 'baru'),
(24, 'magic com',              'Barang rumah tangga', 21, 'baru/garansi');

-- Set primary key
ALTER TABLE `barang`
  ADD PRIMARY KEY (`idbarang`);

-- Set AUTO_INCREMENT mulai dari 25 (lanjut dari data terakhir id=24)
ALTER TABLE `barang`
  MODIFY `idbarang` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=25;

COMMIT;
