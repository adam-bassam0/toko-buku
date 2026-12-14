# BukuKu — Laravel Edition

Migrasi backend toko buku **BukuKu** dari PHP native ke **Laravel 13**. Tampilan Bootstrap 5, aset CSS/JS, alur belanja, dan fitur admin tetap dipertahankan. Aplikasi PHP native yang lama disimpan di folder [`legacy/`](legacy/) sebagai referensi.

> **Penting:** jalankan aplikasi dari **root project Laravel** (`php artisan serve` atau DocumentRoot ke `public/`). Jangan membuka folder `legacy/` — itu aplikasi lama dan tampilannya masih versi lama.

## Fitur

- Katalog buku dengan pencarian, filter kategori, dan pengurutan harga/judul.
- Halaman detail buku dan modal *quick view*.
- Registrasi, login, logout, dan proteksi halaman dengan middleware `auth`.
- Keranjang belanja berbasis session (tambah, ubah jumlah, hapus, kosongkan).
- Checkout dengan pembaruan stok **ACID** (`DB::transaction`, `lockForUpdate`, decrement bersyarat).
- Simulasi pembayaran **QRIS** dan **transfer bank**, plus unggah bukti pembayaran (opsional).
- Riwayat pesanan pengguna dan halaman status pembayaran.
- Panel admin: CRUD buku, CRUD kategori, daftar pesanan, dan lihat bukti pembayaran.
- Role protection: hanya user `role = admin` yang bisa mengakses `/admin`.
- Halaman `/setup` untuk memeriksa status aplikasi dan reset database (khusus `APP_ENV=local`).

## Kebutuhan

- PHP **8.3+** dengan ekstensi `pdo_mysql`, `mbstring`, `fileinfo`, `openssl`.
- Composer 2.
- MySQL / MariaDB (default: `db_toko_buku`).
- Tidak perlu Node.js — Bootstrap dan ikon dimuat dari CDN.

## Instalasi

### Clone dari GitHub

```bash
git clone -b develop https://github.com/adam-bassam0/pemweb-toko-buku.git
cd pemweb-toko-buku
```

Branch `main` di repo `https://github.com/adam-bassam0/toko-buku.git` juga sudah berisi tampilan terbaru.

### Setup cepat

Setelah database dibuat (lihat di bawah):

```bash
composer setup
php artisan serve
```

Perintah `composer setup` akan menyalin `.env`, meng-install dependency, membuat `APP_KEY`, menjalankan migrasi + seeder, dan membersihkan cache.

### Setup manual

```bash
composer install
copy .env.example .env        # Windows
# cp .env.example .env        # macOS/Linux
php artisan key:generate
```

Sesuaikan koneksi database di `.env`:

```dotenv
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=db_toko_buku
DB_USERNAME=root
DB_PASSWORD=
```

Buat database lalu jalankan migrasi dan seeder:

```bash
mysql -u root -e "CREATE DATABASE IF NOT EXISTS db_toko_buku CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;"
php artisan migrate --seed
```

Seeder akan mengimpor katalog dari `database/seeders/data/katalog.sql` (6 kategori, 57 buku) dan membuat akun demo. Data katalog tidak diduplikasi jika sudah ada.

Jalankan aplikasi:

```bash
php artisan serve
```

Buka <http://127.0.0.1:8000>.

## Memperbarui Aplikasi (setelah `git pull`)

Jalankan dari folder project yang **sama** dengan yang dilayani web server:

```bash
git pull
composer install          # jika composer.lock berubah
php artisan optimize:clear
php artisan migrate       # jika ada migration baru
```

Lalu lakukan **hard refresh** di browser (`Ctrl + Shift + R`) sekali.

Catatan:

- `DocumentRoot` Apache/Laragon harus mengarah ke folder `public/` di project ini, bukan root project atau folder clone lain.
- Jika memakai `php artisan serve`, jalankan dari root project hasil pull.
- Tautan CSS/JS sudah memakai versi otomatis (`?v=<waktu file>`), jadi setelah pull browser akan mengambil aset terbaru tanpa perlu mengubah nama file.
- Tampilan baru memakai palet Oat Silk `#E2D8CB`, Mulberry Kiss `#56061D`, Blue Reverie `#507593`, dan Midnight Custard `#022E4A`.

## Akun Demo

| Role  | Email               | Password   |
|-------|---------------------|------------|
| Admin | `admin@bukuku.test` | `admin123` |
| User  | `budi@bukuku.test`  | `user123`  |

## Perintah Berguna

```bash
php artisan migrate:fresh --seed   # reset total database + data demo
php artisan test                   # jalankan test suite
php artisan route:list             # daftar route
php artisan optimize:clear         # bersihkan cache config/route/view
```

Reset juga bisa dilakukan dari halaman `/setup`, tetapi hanya aktif saat `APP_ENV=local` dan untuk admin.

## Struktur Penting

```
app/
  Http/Controllers/          # Catalog, Cart, Checkout, Payment, Order, Auth, Setup
  Http/Controllers/Admin/    # Book, Category, Order management
  Http/Middleware/           # EnsureUserIsAdmin
  Http/Requests/             # Validasi form (login, register, buku, kategori)
  Models/                    # User, Kategori, Buku, Pesanan, DetailPesanan, Pembayaran
  Policies/PesananPolicy.php # Otorisasi pesanan & bukti pembayaran
  Services/CartService.php   # Logika keranjang session
database/
  migrations/                # Skema domain + tabel bawaan Laravel
  seeders/                   # Import katalog & akun demo
resources/views/             # Blade: catalog, cart, checkout, payments, orders, auth, admin, setup
routes/web.php               # Semua route web
public/assets/               # style.css & script.js dari aplikasi lama
legacy/                      # Aplikasi PHP native sebelum migrasi
```

## Catatan Migrasi

- URL lama berbasis `.php` diganti route Laravel yang bersih, misalnya `index.php` → `/`, `detail.php?id=1` → `/buku/1`, `keranjang.php` → `/keranjang`.
- Nama tabel dan kolom domain (`kategori`, `buku`, `pesanan`, `detail_pesanan`, `pembayaran`) dipertahankan agar kompatibel dengan database aplikasi lama.
- Migrasi domain memakai guard `Schema::hasTable()`, sehingga aman dijalankan pada database yang sudah berisi data native.
- Bukti pembayaran baru disimpan privat di `storage/app/private/bukti` dan hanya bisa diakses lewat route ber-otorisasi. Bukti lama di `storage/uploads/bukti/...` tetap dilayani untuk kompatibilitas.
- Harga, total, dan subtotal disimpan sebagai `decimal(12,2)`; perhitungan checkout memakai transaksi database agar stok tidak minus saat ada pembelian bersamaan.
