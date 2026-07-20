# DB Toko Elektronik

Aplikasi CRUD berbasis PHP/MySQL untuk pembelajaran semester 2. Mengelola data karyawan, pelanggan, produk, keranjang belanja, dan transaksi toko elektronik.

## Fitur

- **Autentikasi** — Login/logout dengan session, password di-hash (Bcrypt), dua role (Admin & Siswa)
- **CRUD lengkap** — 5 modul: Karyawan, Pelanggan, Produk, Keranjang, Transaksi
- **Role-based access** — Admin bisa menambah/mengedit/menghapus, Siswa hanya baca
- **Form modal** — Semua form tambah/edit tampil sebagai popup tanpa navigasi halaman
- **Invoice** — Detail transaksi dengan cetak, tampil di modal popup
- **Grafik penjualan** — Dashboard menampilkan chart penjualan 7 hari terakhir (Chart.js)
- **Log aktivitas** — Semua perubahan tercatat otomatis
- **Backup database** — Download file SQL dari halaman admin
- **Dark mode** — Toggle gelap/terang tersimpan di localStorage
- **Keamanan** — CSRF token pada semua form, prepared statements, validasi format ID
- **Pencarian & paginasi** — Setiap halaman daftar memiliki fitur cari dan halaman

## Persyaratan

- PHP 8.1+
- MySQL 8.0+
- XAMPP / FlyEnv / Laragon / PHP built-in server

## Instalasi

1. Import database:
   ```bash
   mysql -u root -p < db.mysql
   ```
   (Membuat database `TokoElektronik` dengan semua tabel + data contoh)

2. Konfigurasi koneksi (`koneksi.php`):
   ```php
   $host = "localhost";
   $user = "root";
   $pass = "root";
   $db   = "TokoElektronik";
   ```

3. Jalankan server:
   ```bash
   php -S localhost:8000
   ```
   Atau deploy di XAMPP/FlyEnv (letakkan folder di `htdocs/` atau `www/`).

4. Buka browser:
   ```
   http://localhost:8000
   ```

## Login Default

| Username | Password | Role  |
|----------|----------|-------|
| admin    | admin123 | Admin |
| siswa    | siswa123 | Siswa |

## Struktur Database

Database `TokoElektronik` terdiri dari tabel-tabel berikut:

| Tabel         | Keterangan                        | Prefix ID |
|---------------|-----------------------------------|-----------|
| `users`       | Akun pengguna (Admin/Siswa)       | —         |
| `karyawan`    | Data karyawan toko                | KY        |
| `pelanggan`   | Data pelanggan                    | PL        |
| `produk`      | Daftar produk dengan stok & harga | PD        |
| `keranjang`   | Item keranjang belanja            | KR        |
| `transaksi`   | Transaksi penjualan               | TR        |
| `log_aktivitas` | Riwayat perubahan data          | —         |

Relasi: `transaksi` → `karyawan`, `pelanggan`, `keranjang`; `keranjang` → `pelanggan`, `produk`.

## Struktur Aplikasi

```
├── index.php               Pengarah (redirect ke dashboard/login)
├── login.php               Halaman login
├── login_process.php       Proses autentikasi
├── logout.php              Proses logout
├── dashboard.php           Halaman utama + grafik penjualan
├── profile.php             Profil & reset password
├── activity_log.php        Log aktivitas
├── backup.php              Backup database
├── koneksi.php             Koneksi DB + fungsi helper
├── db.mysql                Skema database + seed data
├── AGENTS.md               Konfigurasi untuk AI coding assistant
│
├── layouts/                Template layout
│   ├── header.php          Header HTML + proteksi halaman
│   ├── sidebar.php         Navigasi sidebar
│   ├── topbar.php          Topbar + profil dropdown
│   └── footer.php          Footer + JS
│
├── assets/
│   ├── css/style.css       Stylesheet (CSS variables, dark mode)
│   ├── js/main.js          Interaktivitas (sidebar, dropdown, dark mode)
│   └── images/             Aset gambar
│
├── {karyawan,pelanggan,produk,keranjang,transaksi}/
│   ├── {module}.php             Daftar data + cari
│   ├── tambah_{module}.php      Form tambah
│   ├── edit_{module}.php        Form edit
│   ├── hapus_{module}.php       Hapus data
│   └── detail_transaksi.php     Invoice (khusus transaksi)
│
└── backup/                 Hasil backup database (*.sql)
```

## Role Model

| Fitur          | Admin | Siswa |
|----------------|-------|-------|
| Lihat data     | ✅    | ✅    |
| Tambah data    | ✅    | ❌    |
| Edit data      | ✅    | ❌    |
| Hapus data     | ✅    | ❌    |
| Backup DB      | ✅    | ❌    |
| Lihat log      | ✅    | ✅    |
| Reset password | ✅    | ✅    |

## Teknologi

- **Backend:** PHP 8.1+ (prosedural, prepared statements)
- **Database:** MySQL 8.0 (InnoDB, foreign keys, cascade)
- **Frontend:** CSS Custom Properties, Flexbox, Grid, Chart.js, FontAwesome
- **Security:** session-based auth, Bcrypt, CSRF tokens, input validation

## Catatan

- `stockProduk` bertipe `int` di database tapi form menggunakan `step="1"` (float input).
- Fungsi `kurangi_stok()` / `kembalikan_stok()` masih menggunakan interpolasi string langsung.
- Semua output sudah melewati `htmlspecialchars()` untuk mencegah XSS.
