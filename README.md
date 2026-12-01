# Sistem Informasi Unit Kesehatan Sekolah (SI-UKS)

Aplikasi web berbasis **Laravel 12 + MySQL + Tailwind CSS v4** untuk membantu pengelolaan data siswa, stok obat/perlengkapan P3K, dan pencatatan riwayat kunjungan serta pemberian obat di Unit Kesehatan Sekolah (UKS).

## Fitur Utama

### Fitur Wajib
- **Arsitektur MVC Laravel 12** dengan **Eloquent ORM**, **Form Request Validation**, **Migration**, dan **Seeder**.
- **3 Tabel Terhubung (MySQL)**:
  - `siswas` (`1 : N` ke `kunjungans`)
  - `obats` (`1 : N` ke `kunjungans`)
  - `kunjungans` (`N : 1` ke `siswas` dan `obats`)
- **CRUD Data Siswa** (Tambah, Lihat & Detail Riwayat Kunjungan Siswa, Ubah, Hapus).
- **CRUD Data Obat & P3K** (Tambah, Lihat & Detail Pemakaian Obat, Ubah, Hapus) dengan pemotongan & pengembalian stok otomatis saat transaksi kunjungan.
- **CRUD Data Kunjungan UKS** (Mencatat siswa berkunjung, keluhan, obat & jumlah yang diberikan, tindakan, status penanganan, dan waktu kunjungan).

### Fitur Tambahan (Bonus)
- **Akses sederhana tanpa login** untuk semua fitur pengelolaan UKS.
- **Dashboard Statistik & Grafik Interaktif** (Chart.js: Tren kunjungan 7 hari, Distribusi status penanganan, Top 5 obat paling sering dipakai, dan Peringatan stok menipis).
- **Upload Gambar Obat** lengkap dengan validasi file dan pratinjau gambar langsung.
- **Pencarian & Filter Data** pada seluruh modul (Siswa, Obat, Kunjungan termasuk filter rentang tanggal).
- **Export Laporan PDF** (`barryvdh/laravel-dompdf`) dan **Export Laporan Excel `.xlsx`** (`phpoffice/phpspreadsheet`) yang mengikuti filter aktif.

## Panduan Instalasi Lokal

1. **Clone / masuk ke direktori proyek**
   ```bash
   cd Project_Uks
   ```
2. **Install dependensi PHP & Frontend**
   ```bash
   composer install
   npm install
   npm run build
   ```
3. **Konfigurasi Environment (`.env`)**
   Salin `.env.example` menjadi `.env`, atur koneksi MySQL (`DB_DATABASE=uks_pplg`), lalu buat database `uks_pplg` di MySQL.
   ```bash
   php artisan key:generate
   ```
4. **Migrasi, Seeder & Storage Link**
   ```bash
   php artisan storage:link
   php artisan migrate --seed
   ```
5. **Jalankan Server**
   ```bash
   php artisan serve
   ```
   Akses aplikasi melalui `http://127.0.0.1:8000` (atau via Laragon Virtual Host).

## Menjalankan Pengujian Otomatis
```bash
php artisan test
```
