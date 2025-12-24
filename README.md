# Aplikasi Toko Online (Huntrix Fashion)

Aplikasi manajemen toko online berbasis web yang dibangun menggunakan **Laravel 12** dan **MySQL**, dirancang untuk memudahkan pengelolaan produk, pesanan, dan interaksi antara admin dan pelanggan. Aplikasi ini mengusung tema **"Local Fashion Indonesia"** dengan nuansa pink yang estetik dan responsif.

## Fitur Utama

### 🛍️ Pelanggan (User)
- **Katalog Produk Responsif**: Menjelajahi produk dengan tampilan grid yang rapi di desktop maupun mobile.
- **Pencarian Cepat**: Filter produk berdasarkan kategori dan nama (dioptimalkan dengan database indexing).
- **Keranjang Belanja**: Menambahkan produk ke keranjang dan memproses checkout dengan mudah.
- **Pembayaran**: Konfirmasi pembayaran dan upload bukti transfer.
- **Riwayat Pesanan**: Melacak status pesanan dari "Pending" hingga "Selesai".
- **Live Chat**: Fitur chat real-time dengan admin untuk bantuan.

### 🛡️ Administrator (Admin)
- **Dashboard Eksklusif**: Tampilan dashboard khusus dengan tema biru profesional.
- **Manajemen Produk**: CRUD Produk dengan dukungan multi-varian (Warna/Ukuran) dan gambar.
- **Manajemen Pesanan**: Verifikasi pembayaran, update status pengiriman, dan pembatalan.
- **Laporan Penjualan**: Ringkasan performa toko.

## Struktur Database Optimal
Database dirancang dengan relasi yang efisien dan indexing untuk performa tinggi:
- **Indexing**: Kolom `name` dan `category` pada tabel `products` telah di-index untuk mempercepat pencarian.
- **Relasi Strong**: Penggunaan `foreignId` dengan `onDelete('cascade')` untuk menjaga integritas data antara `users`, `products`, dan `orders`.

## Prasyarat Sistem

- **PHP** >= 8.2
- **Composer**
- **Node.js** & **NPM**
- **MySQL**

## Panduan Instalasi Langkah-demi-Langkah

Ikuti instruksi ini untuk mengatur proyek di lingkungan lokal Anda.

### 1. Clone & Setup Project
```bash
git clone https://github.com/username/toko-huntrix.git
cd toko-huntrix
```

### 2. Instalasi Dependensi
Install library PHP dan JavaScript yang dibutuhkan.
```bash
composer install
npm install
```

### 3. Konfigurasi Environment
Salin file `.env.example` dan sesuaikan koneksi database.
```bash
cp .env.example .env
```
Buka file `.env` dan atur:
```ini
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=db_huntrix
DB_USERNAME=root
DB_PASSWORD=
```
*Buat database baru bernama `db_huntrix` di MySQL Anda.*

### 4. Setup Aplikasi
Generate key dan jalankan migrasi database.
```bash
php artisan key:generate
php artisan migrate --seed
```
*Perintah `migrate --seed` akan membuat struktur tabel dan mengisi data awal (admin & user demo).*

### 5. Jalankan Aplikasi
Jalankan server Laravel dan Vite secara bersamaan (buka 2 terminal atau gunakan split terminal).

**Terminal 1 (Backend):**
```bash
php artisan serve
```

**Terminal 2 (Frontend):**
```bash
npm run dev
```

Akses aplikasi di: [http://127.0.0.1:8000](http://127.0.0.1:8000)

## Panduan Penggunaan

### Akun Demo
| Role | Email | Password |
|------|-------|----------|
| **Admin** | `admin@huntrix.com` | `admin123` |
| **User** | `user@example.com` | `password` |

### Skenario Penggunaan

#### Menjadi Admin
1. Login di `http://127.0.0.1:8000/admin/login` dengan akun Admin.
2. Masuk ke menu **Sell/Produk** untuk menambah produk baru. Isi nama, deskripsi, harga, stok, dan upload gambar.
3. Cek menu **Pembelian** untuk memproses pesanan masuk.
4. Gunakan menu **Chat** untuk membalas pesan pelanggan.

#### Menjadi Pelanggan
1. Buka halaman utama `http://127.0.0.1:8000`.
2. Klik **Daftar** untuk akun baru, atau Login dengan akun User.
3. Jelajahi katalog, klik **Tambah ke Keranjang** pada produk yang diinginkan.
4. Buka ikon Keranjang, lalu klik **Checkout**.
5. Setelah checkout, lakukan pembayaran dan upload bukti bayar di menu **Pembayaran**.

## Teknologi
- **Backend**: Laravel 12
- **Frontend**: Blade, Bootstrap 5, Custom CSS (Kawaii Theme)
- **Database**: MySQL 8
- **Build Tool**: Vite

## Lisensi
[MIT License](https://opensource.org/licenses/MIT).
