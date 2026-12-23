# AR Coffee Shop — POS & Self-Order (Laravel 12 + XAMPP MySQL)

Aplikasi **Point of Sale (POS) Kasir & Self-Order QR Meja** untuk **AR Coffee Shop** yang telah dikonversi penuh ke **Laravel 12** (kompatibel dengan PHP 8.2 XAMPP) dan menggunakan database **MySQL XAMPP**.

---

## Fitur Utama
- **Autentikasi Kasir (Laravel Session & Bcrypt):** Login aman berbasis database (`users`).
- **Self-Order Pelanggan (`/menu` & `/menu?table=N`):** Daftar menu diambil dari MySQL (`products`), pencarian & filter kategori, keranjang belanja, simulasi pembayaran Midtrans, serta penyimpanan pesanan ke tabel `orders` & `order_items`.
- **Panel Kasir Real-Time (`/kasir`):** Polling database otomatis setiap 3 detik untuk menerima pesanan baru lintas perangkat/HP, perubahan status (`Mulai Siapkan` &rarr; `Tandai Selesai`), cetak struk pembayaran, dan pembersihan antrean selesai.
- **Riwayat Transaksi MySQL:** Rekap seluruh transaksi di database MySQL lengkap dengan cetak ulang struk.
- **Kelola Menu (CRUD MySQL):** Tambah, edit, aktif/nonaktifkan, dan hapus produk menu langsung dari panel kasir.
- **Generator QR Meja (`/kasir/qr`):** Buat dan cetak kartu QR untuk meja 1–50 yang otomatis mengarah ke URL `/menu?table=N`.

---

## Cara Menjalankan dengan XAMPP MySQL

### 1. Aktifkan MySQL di XAMPP
1. Buka **XAMPP Control Panel**.
2. Klik **Start** pada modul **Apache** dan **MySQL**.
3. Buka browser ke `http://localhost/phpmyadmin`, lalu buat database baru bernama:
   ```sql
   ar_coffee_shop
   ```

### 2. Sesuaikan File `.env`
Buka file `.env` di root project, lalu ubah bagian koneksi database menjadi seperti berikut (sama seperti di `.env.example`):

```env
APP_NAME="AR Coffee Shop"
APP_URL=http://127.0.0.1:8080

DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=ar_coffee_shop
DB_USERNAME=root
DB_PASSWORD=

SESSION_DRIVER=file
CACHE_STORE=file
```

### 3. Jalankan Migrasi & Seeder Database
Buka terminal (PowerShell / CMD) di folder project ini, lalu jalankan menggunakan PHP bawaan XAMPP:

```powershell
C:\xampp\php\php.exe artisan migrate --seed
```

Perintah di atas akan membuat seluruh tabel (`users`, `products`, `orders`, `order_items`, `sessions`, `cache`, `jobs`) sekaligus mengisi data awal:
- **Akun Kasir 1:** ID `admin` / Sandi `kasir123`
- **Akun Kasir 2:** ID `kasir1` / Sandi `kopi123`
- **6 Menu Awal:** Kopi Susu Gula Aren, Americano, Cappuccino, Matcha Latte, Croissant, Roti Bakar.

### 4. Jalankan Server Laravel
```powershell
C:\xampp\php\php.exe artisan serve --port=8080
```
Lalu buka di browser:
- **Halaman Login Utama:** `http://127.0.0.1:8080/login`
- **Panel Kasir:** `http://127.0.0.1:8080/kasir`
- **Generator QR Meja:** `http://127.0.0.1:8080/kasir/qr`
- **Self-Order Pelanggan:** `http://127.0.0.1:8080/menu?table=1`
