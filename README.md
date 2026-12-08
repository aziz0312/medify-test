# SIMRS & Master Items — Medify Coding Test

Aplikasi **Sistem Informasi Manajemen Rumah Sakit (SIMRS)** dan **Master Items** berbasis **Laravel 9**, **PHP 8.2**, **MySQL/MariaDB**, dan **Bootstrap 5**.

---

## Daftar Poin Soal Tes & Link Aksesnya

Tabel berikut memetakan langsung **5 poin Soal Tes Coding Medify** beserta link/URL untuk mengujinya (login terlebih dahulu sebagai `admin` atau `farmasi` di `/login`):

| No | Poin Soal Tes | Link / URL Akses | Lokasi Implementasi |
| :-: | :--- | :--- | :--- |
| **1** | Field `foto` & upload gambar pada CRUD Master Items | `/master-items/form/new` & `/master-items/form/edit/{id}` | [MasterItemsController.php](app/Http/Controllers/MasterItemsController.php), [form.blade.php](resources/views/master_items/form/form.blade.php) |
| **2** | Fix bug filter `Harga Min` & `Harga Max` di index Master Items | `/master-items` (endpoint AJAX `/master-items/search`) | `buildFilteredQuery()` di [MasterItemsController.php](app/Http/Controllers/MasterItemsController.php) |
| **3** | CRUD **Kategori Items** (`kode`, `nama`, relasi many-to-many dengan Master Items, filter `kode`/`nama`, single view daftar item, field Kategori di form Master Items, link menu di sidebar/navbar) | `/kategori-items`, `/kategori-items/form/new`, `/kategori-items/view/{kode}`, `/master-items/form/new` | [KategoriItemsController.php](app/Http/Controllers/KategoriItemsController.php), [KategoriItem.php](app/Models/KategoriItem.php), [app.blade.php](resources/views/layouts/app.blade.php) |
| **4** | Printout **PDF** pada detail/single Kategori Items (nama, kode, tabel item terkait, footer tanggal & waktu cetak) | `/kategori-items/view/{kode}` → tombol **Download PDF** (`/kategori-items/pdf/{kode}`) | `exportPdf()` di [KategoriItemsController.php](app/Http/Controllers/KategoriItemsController.php), [single.blade.php](resources/views/kategori_items/pdf/single.blade.php) |
| **5** | Download **Excel (`.xlsx`)** data Master Items (`No`, `Nama Kategori` terpisah koma, `Nama Items`, `Nama Supplier`, `Harga`, `Laba`, `Harga Jual`) | `/master-items` → tombol **Download Excel** (`/master-items/excel`) | `exportExcel()` di [MasterItemsController.php](app/Http/Controllers/MasterItemsController.php) |

---

## Fitur Utama

### 1. Soal Tes Coding Medify
- **Master Items (`/master-items`)**
  - Upload gambar/foto barang (`foto`) yang disimpan di `storage/app/public/master_items`.
  - Perbaikan filter pencarian `Harga Min` dan `Harga Max` agar dapat digunakan terpisah maupun bersamaan.
  - Penomoran kode item otomatis (`00001`, `00002`, dst.) dan relasi **many-to-many** dengan **Kategori Items**.
  - **Download Excel (`.xlsx`)** via `phpoffice/phpspreadsheet` (`/master-items/excel`) dengan kolom: `No`, `Nama Kategori` (terpisah koma), `Nama Items`, `Nama Supplier`, `Harga`, `Laba`, `Harga Jual`.
  - **Download PDF** daftar item (`/master-items/pdf`) dan detail item (`/master-items/pdf/{kode}`).
- **Kategori Items (`/kategori-items`)**
  - CRUD kategori (`kode` otomatis `KAT-0001` dst., `nama`) dengan relasi many-to-many ke `MasterItem`.
  - Halaman index dengan filter `kode` dan `nama` menggunakan AJAX + DataTables.
  - Halaman detail (`/kategori-items/view/{kode}`) menampilkan kode, nama kategori, dan daftar item terkait.
  - **Download PDF Kategori** (`/kategori-items/pdf/{kode}`) via `barryvdh/laravel-dompdf` berisi nama kategori, kode kategori, tabel item terkait, serta **footer tanggal dan waktu cetak**.

### 2. Modul SIMRS & Hak Akses Berbasis Role
- **Autentikasi Wajib Login** (`/login` & `/register`) dengan 5 level user (`role`):
  - `admin`: Akses penuh ke semua menu.
  - `pendaftaran`: Dashboard SIMRS, Data Pasien, Kunjungan & RM.
  - `dokter`: Dashboard SIMRS, Data Pasien, Kunjungan & RM (rekam medis & resep), Master Items (lihat & PDF).
  - `farmasi`: Dashboard SIMRS, Kunjungan & RM (resep), Master Items, Kategori Items.
  - `kasir`: Dashboard SIMRS, Data Pasien, Billing / Tagihan.
- **Sidebar Tree Menu Modern** responsif di sisi kiri (`layouts/app.blade.php`) yang otomatis menyesuaikan menu sesuai level user.
- **Modul SIMRS Terintegrasi**:
  - **Dashboard SIMRS** (`/simrs`): ringkasan statistik & kunjungan terbaru.
  - **Data Poli** (`/polis`) & **Data Dokter** (`/dokters`).
  - **Data Pasien** (`/pasiens`): nomor rekam medis otomatis (`RM-00001`, dst.) dan riwayat kunjungan.
  - **Kunjungan & Rekam Medis** (`/kunjungans`): registrasi kunjungan (`REG-00001`, dst.), diagnosa, tindakan, biaya jasa, resep obat dari Master Items, dan cetak **Rekam Medis PDF**.
  - **Billing / Kasir** (`/billings`): pembuatan invoice otomatis (`INV-00001`, dst.), konfirmasi pembayaran (`Tunai`, `Transfer`, `BPJS`), dan cetak **Invoice PDF**.

---

## Kebutuhan Sistem

- PHP `>= 8.2` (ekstensi `gd`, `zip`, `xml`, `mbstring` aktif)
- Composer
- Node.js & NPM
- MySQL / MariaDB

---

## Cara Instalasi & Menjalankan (Dari Nol)

1. **Install dependensi PHP & Frontend:**
   ```bash
   composer install
   npm install
   npm run build
   ```
2. **Konfigurasi Environment:**
   ```bash
   cp .env.example .env
   php artisan key:generate
   ```
   Sesuaikan koneksi database pada `.env` (`DB_DATABASE`, `DB_USERNAME`, `DB_PASSWORD`).
3. **Jalankan Migrasi & Storage Link:**
   ```bash
   php artisan migrate
   php artisan storage:link
   ```
4. **Jalankan Server Lokal:**
   ```bash
   php artisan serve --host=127.0.0.1 --port=8000
   ```
5. Buka `http://127.0.0.1:8000` di browser (otomatis diarahkan ke `/login`).

---

## Akses Login & Akun Testing

> **Catatan untuk Penguji:** Karena proses evaluasi hanya menjalankan `php artisan migrate` (tanpa seeder), silakan buat akun baru melalui halaman `/register` dan pilih **Level User** `admin` untuk mengakses seluruh menu.

Untuk pengujian di database lokal, akun berikut sudah tersedia (password semua akun: `password123`):

| Level (`role`) | Email | Password | Hak Akses Menu |
| :--- | :--- | :--- | :--- |
| **Admin** | `admin@medify.test` | `password123` | Semua menu |
| **Pendaftaran** | `pendaftaran@medify.test` | `password123` | Dashboard, Data Pasien, Kunjungan & RM |
| **Dokter** | `dokter@medify.test` | `password123` | Dashboard, Data Pasien, Kunjungan & RM, Master Items (lihat & PDF) |
| **Farmasi** | `farmasi@medify.test` | `password123` | Dashboard, Kunjungan & RM, Master Items, Kategori Items |
| **Kasir** | `kasir@medify.test` | `password123` | Dashboard, Data Pasien, Billing / Tagihan |

---

## Alur Penggunaan Singkat (1 Cycle SIMRS)

1. **Master Data (`admin` / `farmasi`):** Tambahkan Poli (`/polis`), Dokter (`/dokters`), Kategori (`/kategori-items`), dan Master Items (`/master-items`).
2. **Pendaftaran (`admin` / `pendaftaran`):** Daftarkan pasien baru (`/pasiens/create`) lalu daftarkan kunjungan (`/kunjungans/create`).
3. **Pemeriksaan & Resep (`admin` / `dokter`):** Buka detail kunjungan (`/kunjungans/{id}`), isi diagnosa, tindakan, biaya jasa, simpan rekam medis, lalu tambahkan resep obat dari Master Items.
4. **Billing & Pembayaran (`admin` / `kasir`):** Klik **Buat Invoice Billing** di detail kunjungan, lalu konfirmasi pembayaran (`Tunai`/`Transfer`/`BPJS`) di `/billings/{id}` hingga status menjadi **Lunas**.

---

## Pengujian Otomatis

Untuk memverifikasi fitur export PDF Kategori dan Excel Master Items:
```bash
php artisan test --filter=ExportTest
```
