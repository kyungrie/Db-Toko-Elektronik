# AGENTS.md — Toko Elektronik

PHP/MySQL e-learning app for semester 2 students. CRUD + auth + audit log + backup.

## Setup

1. Import `db.mysql` into MySQL (creates `TokoElektronik` database with all tables + seed data)
2. DB creds in `koneksi.php`: host=localhost, user=root, pass=root, db=TokoElektronik
3. Serve via XAMPP / PHP built-in server
4. Default logins: `admin/admin123` (Admin role), `siswa/siswa123` (Siswa role)

## App structure

| Directory | Purpose |
|-----------|---------|
| `layouts/` | header, sidebar, topbar, footer — all pages include these |
| `karyawan/` | CRUD for karyawan (Admin only) |
| `pelanggan/` | CRUD for pelanggan (Admin only) |
| `produk/` | CRUD for produk (Admin only) |
| `keranjang/` | CRUD for keranjang (Admin only) |
| `transaksi/` | CRUD for transaksi (Admin only) |
| `assets/` | css, js, images |

Each module directory has exactly 4 files: `{module}.php` (list), `tambah_{module}.php`, `edit_{module}.php`, `hapus_{module}.php`.

## Auth

- Session-based auth via `login_process.php`
- `layouts/header.php` redirects to `login.php` if no `user_id`; `koneksi.php` starts the session (safe check)
- `koneksi.php::cek_akses(["Admin"])` role-gates admin-only pages — files in subdirs call this on POST
- Session vars: `user_id`, `username`, `nama`, `role`, `email`
- Passwords hashed with `password_hash(Bcrypt)` / verified with `password_verify`
- Login uses prepared statements; CRUD pages use `mysqli_real_escape_string` (not consistently prepared)
- `csrf_token()` / `verify_csrf()` in `koneksi.php` protect all POST forms
- `validasi_id($id, $prefix)` in `koneksi.php` validates char(5) ID format on tambah pages

## Key patterns

- Every page: `require_once "../koneksi.php"` then `require_once "../layouts/{header,sidebar,topbar}.php"`, ends with `require_once "../layouts/footer.php"`
- `$page_title` must be set before including header
- Subdirectory pages use `../` prefix for includes; root-level pages (dashboard, profile, backup, activity_log) use no prefix
- `get_page_params()` / `render_pagination()` from `koneksi.php` for list/search/pagination
- `log_aktivitas($koneksi, $aksi, $tabel, $idData, $detail)` logs every mutation
- Session flash messages: `$_SESSION["success"]` / `$_SESSION["error"]` — displayed in list pages then unset
- IDs are `char(5)` with prefix pattern: KY (karyawan), PL (pelanggan), PD (produk), KR (keranjang), TR (transaksi)

## Role model

- **Admin**: full CRUD on all modules + backup
- **Siswa**: read-only on list pages (badge "Read Only" shown, Edit/Delete buttons hidden). Sidebar conditional with `$menu["role"]`.

## Dev commands

No build system. No package manager. No test framework. No codegen. No linter.
- To run: point Apache/Nginx document root to repo directory, or `php -S localhost:8000`
- DB reset: re-run `db.mysql` in MySQL

## Known quirks

- All tables (including `users`, business tables, `log_aktivitas`) live in `TokoElektronik` database
- `stockProduk` is typed `int` in DB but `step="0.01"` in form (float input for int column — non-breaking)
- `kurangi_stok()` / `kembalikan_stok()` in `koneksi.php` use raw string interpolation (not prepared statements)
- No XSS beyond `htmlspecialchars` on output.
