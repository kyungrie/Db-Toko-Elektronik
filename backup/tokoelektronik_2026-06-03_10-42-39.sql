-- Backup TokoElektronik - 2026-06-03 10:42:39


-- Struktur tabel `karyawan`
CREATE TABLE `karyawan` (
  `idKaryawan` char(5) NOT NULL,
  `namaKaryawan` varchar(50) NOT NULL,
  `posisiKaryawan` enum('staff','manager','admin','teknisi','kasir','gudang') NOT NULL,
  `gajiKaryawan` decimal(19,2) NOT NULL,
  PRIMARY KEY (`idKaryawan`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Data tabel `karyawan`
INSERT INTO `karyawan` VALUES ('KY001','Galang','admin','3000000.00');


-- Struktur tabel `keranjang`
CREATE TABLE `keranjang` (
  `idKeranjang` char(5) NOT NULL,
  `idPelanggan` char(5) NOT NULL,
  `idProduk` char(5) NOT NULL,
  `jumlahProduk` int(11) DEFAULT 1,
  PRIMARY KEY (`idKeranjang`),
  KEY `idProduk` (`idProduk`),
  KEY `idPelanggan` (`idPelanggan`),
  CONSTRAINT `keranjang_ibfk_1` FOREIGN KEY (`idProduk`) REFERENCES `produk` (`idProduk`),
  CONSTRAINT `keranjang_ibfk_2` FOREIGN KEY (`idPelanggan`) REFERENCES `pelanggan` (`idPelanggan`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Data tabel `keranjang`
INSERT INTO `keranjang` VALUES ('KR001','PL001','PD001','2');


-- Struktur tabel `log_aktivitas`
CREATE TABLE `log_aktivitas` (
  `idLog` int(11) NOT NULL AUTO_INCREMENT,
  `idUser` int(11) DEFAULT NULL,
  `username` varchar(50) NOT NULL,
  `aksi` enum('TAMBAH','UBAH','HAPUS','BACKUP') NOT NULL,
  `tabel` varchar(50) NOT NULL,
  `idData` varchar(20) NOT NULL,
  `detail` text DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`idLog`),
  KEY `idUser` (`idUser`)
) ENGINE=InnoDB AUTO_INCREMENT=23 DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

-- Data tabel `log_aktivitas`
INSERT INTO `log_aktivitas` VALUES ('12','1','admin','HAPUS','karyawan','KY002','Karyawan Arie dihapus','2026-06-03 16:54:03');
INSERT INTO `log_aktivitas` VALUES ('13','1','admin','UBAH','produk','PD002','Data produk mouse gaming diperbarui','2026-06-03 17:00:22');
INSERT INTO `log_aktivitas` VALUES ('14','1','admin','HAPUS','produk','PD002','Produk mouse gaming dihapus','2026-06-03 17:08:40');
INSERT INTO `log_aktivitas` VALUES ('15','1','admin','TAMBAH','produk','PD002','Produk keyboard mechanical ditambahkan','2026-06-03 17:09:54');
INSERT INTO `log_aktivitas` VALUES ('16','1','admin','BACKUP','database','-','Backup database: tokoelektronik_2026-06-03_10-32-54.sql','2026-06-03 17:32:54');
INSERT INTO `log_aktivitas` VALUES ('17','1','admin','BACKUP','database','-','Backup database: tokoelektronik_2026-06-03_10-37-12.sql','2026-06-03 17:37:12');
INSERT INTO `log_aktivitas` VALUES ('18','1','admin','BACKUP','database','-','Backup database: tokoelektronik_2026-06-03_10-37-22.sql','2026-06-03 17:37:22');
INSERT INTO `log_aktivitas` VALUES ('19','1','admin','BACKUP','database','-','Backup database: tokoelektronik_2026-06-03_10-38-55.sql','2026-06-03 17:38:55');
INSERT INTO `log_aktivitas` VALUES ('20','1','admin','BACKUP','database','-','Backup database: tokoelektronik_2026-06-03_10-39-18.sql','2026-06-03 17:39:18');
INSERT INTO `log_aktivitas` VALUES ('21','1','admin','BACKUP','database','-','Backup database: tokoelektronik_2026-06-03_10-41-18.sql','2026-06-03 17:41:18');
INSERT INTO `log_aktivitas` VALUES ('22','1','admin','BACKUP','database','-','Backup database: tokoelektronik_2026-06-03_10-41-23.sql','2026-06-03 17:41:23');


-- Struktur tabel `pelanggan`
CREATE TABLE `pelanggan` (
  `idPelanggan` char(5) NOT NULL,
  `namaPelanggan` varchar(50) NOT NULL,
  `alamatPelanggan` varchar(50) NOT NULL,
  `noTlpPelanggan` varchar(13) NOT NULL,
  PRIMARY KEY (`idPelanggan`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Data tabel `pelanggan`
INSERT INTO `pelanggan` VALUES ('PL001','sabrina','bandung','085312345678');


-- Struktur tabel `pembayaran`
CREATE TABLE `pembayaran` (
  `idPembayaran` char(5) NOT NULL,
  `idTransaksi` char(5) NOT NULL,
  `metodePembayaran` enum('transferBank','e-wallet','kartu kredit','cash') DEFAULT NULL,
  `totalPembayaran` decimal(19,2) NOT NULL,
  PRIMARY KEY (`idPembayaran`),
  KEY `idTransaksi` (`idTransaksi`),
  CONSTRAINT `pembayaran_ibfk_1` FOREIGN KEY (`idTransaksi`) REFERENCES `transaksi` (`idTransaksi`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Data tabel `pembayaran`
INSERT INTO `pembayaran` VALUES ('PM001','TR001','cash','10000000.00');


-- Struktur tabel `produk`
CREATE TABLE `produk` (
  `idProduk` char(5) NOT NULL,
  `namaProduk` varchar(50) NOT NULL,
  `hargaProduk` decimal(19,2) NOT NULL,
  `stockProduk` int(11) NOT NULL,
  PRIMARY KEY (`idProduk`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Data tabel `produk`
INSERT INTO `produk` VALUES ('PD001','laptop','5000000.00','13');
INSERT INTO `produk` VALUES ('PD002','keyboard mechanical','500000.00','20');


-- Struktur tabel `transaksi`
CREATE TABLE `transaksi` (
  `idTransaksi` char(5) NOT NULL,
  `idKaryawan` char(5) NOT NULL,
  `idPelanggan` char(5) NOT NULL,
  `idKeranjang` char(5) NOT NULL,
  PRIMARY KEY (`idTransaksi`),
  KEY `idPelanggan` (`idPelanggan`),
  KEY `idKaryawan` (`idKaryawan`),
  KEY `idKeranjang` (`idKeranjang`),
  CONSTRAINT `transaksi_ibfk_1` FOREIGN KEY (`idPelanggan`) REFERENCES `pelanggan` (`idPelanggan`) ON DELETE CASCADE,
  CONSTRAINT `transaksi_ibfk_2` FOREIGN KEY (`idKaryawan`) REFERENCES `karyawan` (`idKaryawan`),
  CONSTRAINT `transaksi_ibfk_3` FOREIGN KEY (`idKeranjang`) REFERENCES `keranjang` (`idKeranjang`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Data tabel `transaksi`
INSERT INTO `transaksi` VALUES ('TR001','KY001','PL001','KR001');


-- Struktur tabel `users`
CREATE TABLE `users` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `username` varchar(50) NOT NULL,
  `password` varchar(255) NOT NULL,
  `nama` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `role` enum('Admin','Siswa') NOT NULL DEFAULT 'Siswa',
  `created_at` timestamp NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `username` (`username`)
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- Data tabel `users`
INSERT INTO `users` VALUES ('1','admin','$2y$10$BB9QgcR993sYbI5J9QK7MuOV96mwZPVn7JRRrxp3fm4l317s8TF5.','Administrator','admin@latihan.com','Admin','2026-06-02 08:51:25');
INSERT INTO `users` VALUES ('2','siswa','$2y$10$OBNjttcacu.EZ9mhEXOH8eFV0IY4v9MGRXz3H0tvx.bYfGTyF2e2y','Siswa Latihan','siswa@latihan.com','Siswa','2026-06-02 08:51:25');

