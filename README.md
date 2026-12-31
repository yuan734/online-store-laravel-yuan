# Online Store - Laravel

## 📸 Screenshot

![Halaman Utama Toko Yuan](docs/toko-yuan.png)

Aplikasi web toko online berbasis **Laravel** yang dirancang untuk memudahkan pengelolaan produk, transaksi pembelian, dan manajemen pelanggan dalam satu sistem.

## ✨ Fitur Utama

- **Katalog Produk:** Menampilkan daftar produk lengkap dengan kategori, harga, stok, dan detail deskripsi.
- **Keranjang Belanja (Cart):** Tambah, ubah jumlah, dan hapus produk dari keranjang sebelum checkout.
- **Checkout & Transaksi:** Proses pemesanan barang dan pencatatan riwayat transaksi.
- **Autentikasi Pengguna:** Sistem Login dan Register untuk pelanggan maupun admin.
- **Panel Admin (Dashboard):**
  - Manajemen (CRUD) Data Produk & Kategori.
  - Manajemen Pesanan / Status Transaksi.
  - Manajemen Data Pengguna.
- **Pencarian & Filter:** Memudahkan pelanggan menemukan produk berdasarkan nama atau kategori.

## 🛠️ Teknologi yang Digunakan

- **Framework:** Laravel (PHP)
- **Database:** MySQL / MariaDB
- **Frontend:** Blade Template Engine, HTML, CSS, JavaScript
- **Local Server:** XAMPP / Laragon

## ⚙️ Panduan Instalasi (Lokal)

Ikuti langkah-langkah berikut untuk menjalankan project ini di komputer lokal:

1. **Clone repository**
   ```bash
   git clone [https://github.com/yuan734/online-store-laravel-yuan.git](https://github.com/yuan734/online-store-laravel-yuan.git)
   cd online-store-laravel-yuan

## 🔐 Akun Demo / Dummy Admin

Akun di bawah ini dibuat otomatis melalui `AdminSeeder` (dijalankan lewat `php artisan db:seed` atau `php artisan migrate --seed`) untuk keperluan pengujian lokal saja:

| Peran | Email | Password |
| :--- | :--- | :--- |
| Admin | `admin@tokoyuan.com` | `password123` |

> **Catatan keamanan:** Kredensial ini hanya untuk *testing* di lingkungan lokal/pengembangan. Jangan gunakan email atau *password* yang sama dengan akun produksi/layanan asli, dan ganti kredensialnya sebelum *deploy* ke server publik.
