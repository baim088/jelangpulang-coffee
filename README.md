<p align="center">
  <img src="public/images/logo.webp" alt="Logo Jelang Pulang Coffee" width="260">
</p>

# Jelang Pulang — Sistem Informasi & POS Kedai Kopi

> *"Satu gelas sebelum arah pulang"*

**Jelang Pulang** adalah aplikasi web sistem informasi manajemen kedai kopi berbasis **Laravel 12** dan **Blade** yang dirancang untuk mendigitalisasi operasional kedai sore hari (`15:00 - 22:00 WIB`). Sistem ini menggabungkan halaman profil kedai publik, pemesanan mandiri pelanggan (*self-order* via QRIS statis & bayar di kasir), sistem kasir (*Point of Sale* walk-in), manajemen inventaris berbasis *Bill of Materials* (BoM), hingga laporan penjualan serta mutasi stok dalam satu aplikasi terpadu.

### Profil Bisnis (Studi Kasus)
- **Nama Kedai:** Jelang Pulang Coffee
- **Jam Operasional:** Senin – Minggu, `15:00 - 22:00 WIB`
- **Alamat:** Jl. Sultan Hasanuddin Dalam No. 12, Melawai, Kebayoran Baru, Jakarta Selatan 12160
- **Email Kontak:** `halo@jelangpulang.id`
- **Demo Online:** [https://jelangpulang.my.id](https://jelangpulang.my.id)

---

## Fitur Utama per Peran (Role)

### 1. Publik & Pelanggan (`user` / Tamu)
- **Halaman Profil & Kontak Kedai:** Landing page dengan etalase menu unggulan, halaman **Tentang Kami** (`/tentang-kami`), serta halaman **Kontak** (`/kontak`) dengan tautan Google Maps, WhatsApp, dan formulir kirim pesan email via SMTP.
- **Autentikasi Pelanggan (OTP Email, Lupa Sandi, & Hapus Akun):** Pendaftaran pelanggan (`/register`) memvalidasi alamat email asli memakai **kode OTP 6 digit** (`email_otps`, masa berlaku 10 menit, maksimal 5 percobaan salah, cooldown kirim ulang 60 detik); tersedia pula alur **Lupa Kata Sandi** (`/lupa-kata-sandi`) khusus akun pelanggan aktif serta fitur **Hapus Akun Permanen** (`DELETE /profil`) dengan verifikasi kata sandi dan proteksi penolakan bila masih terdapat pesanan aktif.
- **Katalog Menu & Pencarian Real-Time (`/katalog`):** Filter kategori (sidebar desktop serta **drawer kategori kiri + kartu horizontal ringkas** pada layar mobile `< 640px`), live search tanpa reload halaman, pembeda menu unggulan, serta modal kustomisasi minuman racikan (**Hot/Ice**, tingkat manis *No Sugar / Less Sugar / Normal*, pilihan es *Normal Ice / Less Ice*, add-on seperti *Oatmilk*, dan catatan) maupun 1-klik tambah cepat untuk camilan/produk jadi.
- **Keranjang & Self-Order Checkout (`/keranjang`, `/checkout`):** Pengaturan kuantitas (`+`/`-`), perhitungan harga live langsung dari database server, validasi ketersediaan stok, pilihan layanan **Dine-in** (wajib nomor meja angka 1–3 digit) atau **Takeaway**, serta pilihan pembayaran **QRIS** atau **Bayar di Kasir**.
- **Pembayaran QRIS & Pelacakan Realtime (`/pesanan/{order_no}`):** Tampilan kode QRIS toko lengkap dengan timer batas waktu bayar, unggah bukti transfer (JPG/PNG maks. 2 MB) yang dilayani aman melalui fallback `/storage/{path}`, pembaruan progres pesanan otomatis tiap 10 detik, serta riwayat pesanan (`/pesanan/riwayat`) dan pengelolaan profil/kata sandi (`/profil`) untuk akun pelanggan login.

### 2. Kasir (`kasir`)
- **Dashboard Antrean Pesanan (`/kasir/antrean`):** Daftar pesanan masuk dengan filter status & lokasi (*Dine-in / Takeaway*), live search, ringkasan metrik harian, pratinjau bukti transfer QRIS, **modal konfirmasi pembayaran custom**, notifikasi dropdown + toast realtime + bunyi *chime*, verifikasi pembayaran (memotong stok secara atomik), pembatalan dengan alasan wajib, hingga penyelesaian pesanan (`selesai`).
- **POS Walk-in (`/kasir/pos`):** Input transaksi tatap muka dengan kustomisasi minuman/add-on, kalkulator uang tunai dengan tombol pecahan cepat & kembalian otomatis, opsi pembayaran QRIS toko, serta pintasan cetak struk setelah transaksi tersimpan.
- **Struk Thermal 58 mm & Rekap Shift (`/kasir/rekap`):** Format struk siap cetak berbasis CSS untuk printer thermal 58 mm dan ringkasan shift harian berdasarkan metode pembayaran (Tunai vs QRIS).

### 3. Admin (`admin`)
- **Dashboard & Pusat Notifikasi Operasional (`/admin/dashboard`):** Ringkasan omzet harian, perbandingan Tunai vs QRIS, grafik omzet 7 hari, 5 menu terlaris, *Low Stock Alert*, dan panel notifikasi 2 tab (*Perlu Tindakan* untuk stok habis/menipis, refund tertunda, verifikasi kedaluwarsa, racikan tanpa resep, serta *Aktivitas 24 Jam*).
- **Master Data & Pengaturan Toko:** CRUD Kategori, Item Stok (`bahan`, `kemasan`, `jadi`), Produk Menu & Pemetaan Resep BoM (termasuk substitusi bahan add-on serta kalkulasi HPP & margin kotor), Manajemen Akun Pengguna (RBAC & *soft delete*), serta Pengaturan Profil Kedai & unggah gambar QRIS resmi.
- **Inventaris, Void & Refund:** Pencatatan pembelian *Restock* dengan konversi satuan beli ke satuan pakai terkecil (`IN`), *Stock Opname* untuk penyesuaian stok fisik (`adjustment`), Jurnal Mutasi Stok *append-only* (`/admin/mutasi-stok`), serta fitur *Void* pesanan terbayar (`void` kembali ke stok / `waste`) dan pencatatan *Refund* manual (`/admin/pesanan`).
- **Laporan & Ekspor (`/admin/laporan-penjualan`, `/admin/laporan-stok`):** Filter periode **Harian**, **Mingguan**, **Bulanan**, dan **rentang tanggal kustom**, rincian per metode/kanal, rekap stok periodik (`Stok Awal + Masuk − Keluar = Stok Akhir`), serta ekspor langsung ke **PDF berbasis teks murni** (font Poppins/Inter) dan **Excel (`.xlsx`)**.

---

## Tech Stack

| Kategori | Teknologi / Paket |
| --- | --- |
| **Backend Framework** | Laravel 12 (`laravel/framework` `^12.0`), PHP `^8.2` (disarankan **PHP >= 8.3** sesuai kebutuhan `maatwebsite/excel`) |
| **Frontend & UI** | Blade Templates, Tailwind CSS v4 (`@tailwindcss/vite` `^4.0`), Alpine.js `3.14.8` |
| **Asset Bundler** | Vite `^6.0`, `laravel-vite-plugin` `^1.2` |
| **Database** | MySQL 8 / MariaDB (operasional lokal/produksi, 24 tabel) & SQLite (pengujian otomatis) |
| **Ekspor Laporan** | `barryvdh/laravel-dompdf` `^3.1` (PDF), `maatwebsite/excel` `^4.0` (`.xlsx`) |
| **Email & Notifikasi** | Laravel Mail — SMTP Domain Produksi (`noreply@jelangpulang.my.id`) / Mailtrap Sandbox (lokal) |
| **Pengujian Otomatis** | PHPUnit `^11.5` (Feature & Unit Test — 79 test, 786 asersi) |

---

## Prasyarat & Panduan Instalasi Lokal

### Prasyarat
- **PHP** >= 8.3 (dengan ekstensi standar Laravel seperti `pdo_mysql`, `gd`, `mbstring`, `zip`, `xml`)
- **Composer**
- **Node.js** & **NPM** *(opsional bila aset `public/build` sudah tersedia)*
- **MySQL 8 / MariaDB** (dapat menggunakan Laragon, XAMPP, atau Docker)

### Langkah Instalasi
1. **Clone repository (atau ekstrak arsip proyek) dan masuk ke direktori proyek:**
   ```bash
   git clone <url-repository-git> jelangpulang-coffee
   cd jelangpulang-coffee
   ```

2. **Instal dependensi PHP dan kompilasi aset frontend:**
   ```bash
   composer install
   npm install
   npm run build
   ```
   *(Jika mengekstrak arsip proyek yang sudah menyertakan folder `vendor/` dan `public/build/`, langkah ini dapat dilewati).*

3. **Salin dan sesuaikan file environment:**
   ```bash
   cp .env.example .env
   ```
   Buka file `.env`, buat database MySQL baru (misal `jelangpulang`), lalu sesuaikan koneksi database dan **Mailtrap Sandbox** (atau SMTP produksi):
   ```dotenv
   APP_NAME="JelangPulang"
   APP_URL=http://127.0.0.1:8000

   DB_CONNECTION=mysql
   DB_HOST=127.0.0.1
   DB_PORT=3306
   DB_DATABASE=jelangpulang
   DB_USERNAME=root
   DB_PASSWORD=

   MAIL_MAILER=smtp
   MAIL_SCHEME=null
   MAIL_HOST=sandbox.smtp.mailtrap.io
   MAIL_PORT=2525
   MAIL_USERNAME=isi_username_mailtrap_anda
   MAIL_PASSWORD=isi_password_mailtrap_anda
   MAIL_FROM_ADDRESS="halo@jelangpulang.id"
   MAIL_FROM_NAME="${APP_NAME}"
   ```

4. **Generate kunci aplikasi dan isi database:**
   - **Melalui migrasi & seeder Laravel:**
     ```bash
     php artisan key:generate
     php artisan migrate:fresh --seed
     ```
   - **Atau melalui impor file SQL:** impor file `jelangpulang.sql` ke database MySQL yang telah dibuat, lalu jalankan `php artisan key:generate`.
   - *(Opsional)* `php artisan storage:link` — meskipun tanpa symlink, berkas gambar di `storage/app/public/` tetap dilayani melalui route fallback `/storage/{path}` di `routes/web.php`.

5. **Jalankan server pengembangan lokal:**
   ```bash
   php artisan serve
   ```
   Buka aplikasi di browser melalui `http://127.0.0.1:8000` (atau virtual host Laragon seperti `http://jelangpulang-coffee.test`).

6. **Menjalankan Suite Pengujian (Opsional):**
   ```bash
   php artisan test
   ```

---

## Akun Demo / Seeder Login

Setelah menjalankan `php artisan migrate:fresh --seed`, akun berikut otomatis tersedia dari `JelangPulangSeeder` dan `DemoOperationsSeeder`:

| Role | Nama Akun | Email | Password | Akses |
| --- | --- | --- | --- | --- |
| **Admin** | Pak Anton | `admin@jelangpulang.test` | `password` | `/admin/dashboard` |
| **Kasir** | Sari (Kasir) | `kasir@jelangpulang.test` | `password` | `/kasir/antrean` & `/kasir/pos` |
| **Kasir** | Budi Santoso (Kasir) | `budi.kasir@jelangpulang.test` | `password` | `/kasir/antrean` & `/kasir/pos` |
| **Pelanggan** | Dimas | `user@jelangpulang.test` | `password` | Katalog, Self-Order, `/profil` |

> Selain akun utama di atas, `DemoOperationsSeeder` juga menyediakan 10 akun pelanggan sampel tambahan (mis. `raka@jelangpulang.test`, `nadia@jelangpulang.test`) dengan kata sandi yang sama (`password`) serta data transaksi operasional untuk menguji laporan dan antrean. **Pastikan mengganti atau menonaktifkan seluruh akun default seeder sebelum deploy ke server produksi.**

---

## Struktur Direktori Utama

```text
jelangpulang-coffee/
├── app/
│   ├── Exports/            # Kelas ekspor Excel laporan penjualan & stok (Maatwebsite Excel)
│   ├── Http/
│   │   ├── Controllers/    # Controller Publik, Pelanggan, Kasir POS, dan Back-Office Admin
│   │   └── Middleware/     # Middleware RBAC pembatasan peran (EnsureRole)
│   ├── Mail/               # Mailable untuk OTP pendaftaran & formulir kontak (RegisterOtpMail, ContactInquiryMail)
│   ├── Models/             # Model Eloquent (Order, Product, StockItem, Recipe, Refund, EmailOtp, dll.)
│   └── Services/           # Logika bisnis terpusat (OrderService, StockService, CartService, ReportService, AdminNotificationService)
├── database/
│   ├── migrations/         # Skema 24 tabel (inti operasional kedai, BoM, mutasi stok, order, email_otps, & Laravel)
│   └── seeders/            # JelangPulangSeeder (master & BoM) dan DemoOperationsSeeder (data uji)
├── public/
│   └── images/             # Aset gambar publik (logo, hero, foto menu WebP, tentang kami, favicon, QRIS)
├── resources/
│   ├── css/                # Konfigurasi token desain Tailwind CSS v4 (Poppins & Inter)
│   ├── js/                 # Utilitas frontend (debounce live search & Vite entry)
│   └── views/              # Blade templates & komponen layout (admin, kasir, customer, auth, mail, PDF export)
├── routes/
│   └── web.php             # Definisi seluruh rute aplikasi, middleware role, & fallback aset /storage/{path}
└── tests/
    └── Feature/            # Suite test otomatis alur bisnis, OTP, reset sandi, hapus akun, RBAC, IDOR, stok, & laporan
```
