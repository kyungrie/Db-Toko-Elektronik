-- Backup TokoElektronik - 2026-06-27 07:11:54


-- Struktur tabel `karyawan`
CREATE TABLE `karyawan` (
  `idKaryawan` char(5) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `namaKaryawan` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `posisiKaryawan` enum('staff','manager','admin','teknisi','kasir','gudang') CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `gajiKaryawan` decimal(19,2) NOT NULL,
  PRIMARY KEY (`idKaryawan`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Data tabel `karyawan`
INSERT INTO `karyawan` VALUES ('KY001','Galang','admin','2000000.00');
INSERT INTO `karyawan` VALUES ('KY002','ariq','teknisi','50000000.00');


-- Struktur tabel `keranjang`
CREATE TABLE `keranjang` (
  `idKeranjang` char(5) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `idPelanggan` char(5) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `idProduk` char(5) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `jumlahProduk` int DEFAULT '1',
  PRIMARY KEY (`idKeranjang`),
  KEY `idProduk` (`idProduk`),
  KEY `idPelanggan` (`idPelanggan`),
  CONSTRAINT `keranjang_ibfk_1` FOREIGN KEY (`idProduk`) REFERENCES `produk` (`idProduk`),
  CONSTRAINT `keranjang_ibfk_2` FOREIGN KEY (`idPelanggan`) REFERENCES `pelanggan` (`idPelanggan`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Data tabel `keranjang`
INSERT INTO `keranjang` VALUES ('KR001','PL001','PD001','2');
INSERT INTO `keranjang` VALUES ('KR002','PL001','PD002','2');


-- Struktur tabel `log_aktivitas`
CREATE TABLE `log_aktivitas` (
  `idLog` int NOT NULL AUTO_INCREMENT,
  `idUser` int NOT NULL,
  `username` varchar(50) NOT NULL,
  `aksi` enum('TAMBAH','UBAH','HAPUS','BACKUP') NOT NULL,
  `tabel` varchar(50) NOT NULL,
  `idData` varchar(20) NOT NULL,
  `detail` text,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`idLog`),
  KEY `idUser` (`idUser`),
  CONSTRAINT `log_aktivitas_ibfk_1` FOREIGN KEY (`idUser`) REFERENCES `users` (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=18 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- Data tabel `log_aktivitas`
INSERT INTO `log_aktivitas` VALUES ('1','1','admin','TAMBAH','karyawan','KY002','Karyawan ariq ditambahkan','2026-06-23 11:17:11');
INSERT INTO `log_aktivitas` VALUES ('2','1','admin','TAMBAH','produk','PD002','Produk PC gaming ditambahkan','2026-06-24 21:25:23');
INSERT INTO `log_aktivitas` VALUES ('3','1','admin','TAMBAH','keranjang','KR002','Keranjang KR002 ditambahkan','2026-06-24 21:26:59');
INSERT INTO `log_aktivitas` VALUES ('4','1','admin','HAPUS','keranjang','KR002','Keranjang KR002 dihapus','2026-06-24 21:27:57');
INSERT INTO `log_aktivitas` VALUES ('5','1','admin','TAMBAH','keranjang','KR002','Keranjang KR002 ditambahkan','2026-06-24 21:28:16');
INSERT INTO `log_aktivitas` VALUES ('6','1','admin','HAPUS','keranjang','KR002','Keranjang KR002 dihapus','2026-06-24 21:28:33');
INSERT INTO `log_aktivitas` VALUES ('7','1','admin','TAMBAH','keranjang','KR002','Keranjang KR002 ditambahkan','2026-06-24 21:29:02');
INSERT INTO `log_aktivitas` VALUES ('8','1','admin','TAMBAH','transaksi','TR002','Transaksi TR002 ditambahkan','2026-06-24 21:29:48');
INSERT INTO `log_aktivitas` VALUES ('9','1','admin','UBAH','transaksi','TR002','Transaksi TR002 diperbarui','2026-06-24 21:30:24');
INSERT INTO `log_aktivitas` VALUES ('10','1','admin','UBAH','transaksi','TR002','Transaksi TR002 diperbarui','2026-06-24 21:52:40');
INSERT INTO `log_aktivitas` VALUES ('11','1','admin','TAMBAH','karyawan','KY003','Karyawan dimas ditambahkan','2026-06-27 13:03:15');
INSERT INTO `log_aktivitas` VALUES ('12','1','admin','UBAH','karyawan','KY003','Data karyawan dimas diperbarui','2026-06-27 13:03:49');
INSERT INTO `log_aktivitas` VALUES ('13','1','admin','HAPUS','karyawan','KY003','Karyawan dimas dihapus','2026-06-27 13:04:06');
INSERT INTO `log_aktivitas` VALUES ('14','1','admin','BACKUP','database','-','Backup database: tokoelektronik_2026-06-27_06-05-51.sql','2026-06-27 13:05:51');
INSERT INTO `log_aktivitas` VALUES ('15','1','admin','TAMBAH','karyawan','KY003','Karyawan david ditambahkan','2026-06-27 14:10:41');
INSERT INTO `log_aktivitas` VALUES ('16','1','admin','UBAH','karyawan','KY003','Data karyawan david diperbarui','2026-06-27 14:10:57');
INSERT INTO `log_aktivitas` VALUES ('17','1','admin','HAPUS','karyawan','KY003','Karyawan david dihapus','2026-06-27 14:11:10');


-- Struktur tabel `pelanggan`
CREATE TABLE `pelanggan` (
  `idPelanggan` char(5) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `namaPelanggan` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `alamatPelanggan` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `noTlpPelanggan` varchar(13) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  PRIMARY KEY (`idPelanggan`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Data tabel `pelanggan`
INSERT INTO `pelanggan` VALUES ('PL001','agil','bandung','085312345678');


-- Struktur tabel `produk`
CREATE TABLE `produk` (
  `idProduk` char(5) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `namaProduk` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `hargaProduk` decimal(19,2) NOT NULL,
  `stockProduk` int NOT NULL,
  PRIMARY KEY (`idProduk`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Data tabel `produk`
INSERT INTO `produk` VALUES ('PD001','laptop','5000000.00','13');
INSERT INTO `produk` VALUES ('PD002','PC gaming','14500000.00','10');


-- Struktur tabel `transaksi`
CREATE TABLE `transaksi` (
  `idTransaksi` char(5) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `idKaryawan` char(5) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `idPelanggan` char(5) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `idKeranjang` char(5) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `tanggalTransaksi` datetime DEFAULT CURRENT_TIMESTAMP,
  `statusTransaksi` enum('pending','selesai','batal') CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'pending',
  `metodePembayaran` enum('transferBank','e-wallet','kartu kredit','cash') CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `totalPembayaran` decimal(19,2) DEFAULT NULL,
  PRIMARY KEY (`idTransaksi`),
  KEY `idPelanggan` (`idPelanggan`),
  KEY `idKaryawan` (`idKaryawan`),
  KEY `idKeranjang` (`idKeranjang`),
  CONSTRAINT `transaksi_ibfk_1` FOREIGN KEY (`idPelanggan`) REFERENCES `pelanggan` (`idPelanggan`) ON DELETE CASCADE,
  CONSTRAINT `transaksi_ibfk_2` FOREIGN KEY (`idKaryawan`) REFERENCES `karyawan` (`idKaryawan`),
  CONSTRAINT `transaksi_ibfk_3` FOREIGN KEY (`idKeranjang`) REFERENCES `keranjang` (`idKeranjang`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Data tabel `transaksi`
INSERT INTO `transaksi` VALUES ('TR001','KY001','PL001','KR001','2026-06-06 12:01:46','selesai','cash','10000000.00');
INSERT INTO `transaksi` VALUES ('TR002','KY002','PL001','KR002','2026-06-24 14:29:00','pending','cash','29000000.00');


-- Struktur tabel `users`
CREATE TABLE `users` (
  `id` int NOT NULL AUTO_INCREMENT,
  `username` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci NOT NULL,
  `password` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci NOT NULL,
  `nama` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci NOT NULL,
  `email` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci NOT NULL,
  `role` enum('Admin','Karyawan') CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci NOT NULL DEFAULT 'Karyawan',
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `username` (`username`)
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- Data tabel `users`
INSERT INTO `users` VALUES ('1','admin','$2y$10$BB9QgcR993sYbI5J9QK7MuOV96mwZPVn7JRRrxp3fm4l317s8TF5.','Administrator','admin@latihan.com','Admin','2026-06-06 12:01:46');
INSERT INTO `users` VALUES ('2','karyawan','$2y$10$Xu07r8euYHj/d7SPmQSRo.LUOtX24GVfSztn36vACF05dI7FcM2Tm','Karyawan','karyawan@latihan.com','Karyawan','2026-06-06 12:01:46');
INSERT INTO `users` VALUES ('3','mahasiswa','$2y$10$i9HRksZa1g33gk/UCczbSeW5FcLyDCRCeyPFEhRGoCqv.EgWyl2.i','mahasiswa','mahasiswa@latihan.com','Karyawan','2026-06-22 20:27:20');

