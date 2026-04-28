# dKrispy POS Web App

Aplikasi **Point of Sale (POS)** sederhana berbasis **PHP + MySQL** untuk operasional outlet dKrispy.

## Fitur Utama

- Login pengguna (owner/admin dan kasir).
- Dashboard dengan carousel menu dan grafik penjualan (Chart.js).
- Manajemen menu (tambah, ubah, hapus) + upload foto.
- Manajemen order:
  - buat order,
  - tambah item order,
  - edit/hapus item order,
  - proses pembayaran (cash & QRIS),
  - cetak struk.
- Manajemen user (khusus owner/admin).
- Halaman customer dan laporan transaksi.

## Teknologi

- PHP (native, tanpa framework)
- MySQL / MariaDB
- Bootstrap 5
- jQuery + DataTables
- Chart.js

## Struktur Folder Singkat

```text
.
├── index.php                # Router utama berdasarkan query `x`
├── main.php                 # Layout utama (header + sidebar + content)
├── login.php                # Halaman login
├── home.php                 # Dashboard
├── menu.php                 # CRUD daftar menu
├── orders.php               # CRUD order
├── order_item.php           # Detail item order & pembayaran
├── report.php               # Laporan transaksi
├── user.php                 # CRUD user
├── customers.php            # Data customer/order
├── assets/                  # CSS, JS, image
├── proses/                  # Seluruh proses backend (insert/update/delete/login)
└── mysql/data/              # Data directory MySQL lokal (snapshot)
```

## Kebutuhan Sistem

- PHP 8.x (minimal 7.4 masih bisa untuk sebagian fitur)
- MySQL/MariaDB
- Web server lokal (Apache/Nginx) atau PHP built-in server

## Konfigurasi Database

Koneksi database saat ini ada di file `proses/connect.php`:

- Host: `localhost`
- User: `root`
- Password: *(kosong)*
- Database: `db_d'kriuk`

> Pastikan nama database sesuai (termasuk tanda petik `'` pada nama database), atau ubah konfigurasi koneksi sesuai environment Anda.

### Tabel yang digunakan aplikasi

- `tb_user`
- `tb_daftar_menu`
- `tb_kategori_menu`
- `tb_order`
- `tb_list_order`
- `tb_bayar`

## Cara Menjalankan (Lokal)

### Opsi A — PHP Built-in Server

1. Clone repo lalu masuk ke folder project.
2. Pastikan service MySQL/MariaDB sudah jalan.
3. Buat database dan tabel sesuai kebutuhan aplikasi.
4. Jalankan:

```bash
php -S localhost:8000
```

5. Buka:

```text
http://localhost:8000
```

### Opsi B — Apache (XAMPP/Laragon)

1. Letakkan project di folder web root (mis. `htdocs`).
2. Import/buat database dan tabel.
3. Sesuaikan `proses/connect.php` jika user/password DB berbeda.
4. Akses project lewat browser.

## Akun & Otorisasi

Aplikasi memiliki 2 level akses:

- **Level 1**: Owner/Admin (akses menu, customer, report, user)
- **Level 2**: Kasir (akses operasional order)

Silakan buat data user awal langsung di database (karena repo belum menyertakan seed SQL khusus).

## Catatan Penting

- Password login disimpan dalam bentuk **MD5** (legacy), disarankan upgrade ke `password_hash()`/`password_verify()` untuk keamanan.
- Query masih menggunakan interpolasi string SQL langsung; untuk produksi sangat disarankan migrasi ke prepared statements.
- Folder `mysql/data/` di repo berisi snapshot data lokal; untuk deployment sebaiknya gunakan dump SQL yang bersih.

## Pengembangan Lanjutan (Saran)

- Tambahkan file migration/seed SQL (`database/schema.sql` + `seed.sql`).
- Tambahkan validasi backend dan sanitasi input lebih ketat.
- Refactor struktur kode (service/repository sederhana) agar lebih mudah dirawat.
- Tambahkan `.env` untuk konfigurasi koneksi database.

---
