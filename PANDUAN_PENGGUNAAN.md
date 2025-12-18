# PANDUAN PENGGUNAAN SISTEM DISTRIBUSI HASIL PANEN

## 📋 Daftar Isi
1. [Persiapan Sistem](#persiapan-sistem)
2. [Panduan Instalasi](#panduan-instalasi)
3. [Penggunaan Aplikasi](#penggunaan-aplikasi)
4. [Troubleshooting](#troubleshooting)

---

## Persiapan Sistem

### Requirements
- **PHP 8.1+** - Server-side scripting language
- **MySQL 5.7+** - Database management system
- **Composer** - PHP dependency manager
- **Web Server** - Apache/Nginx (atau PHP built-in server)

### Verifikasi Instalasi
```powershell
# Check PHP version
php -v

# Check Composer
composer -v

# Check MySQL
mysql --version
```

---

## Panduan Instalasi

### Step 1: Persiapan Database

1. Buka MySQL Command Line atau GUI (MySQL Workbench)
2. Buat database baru:
```sql
CREATE DATABASE distribusi_panen CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
```

### Step 2: Konfigurasi Aplikasi

1. **Copy file environment:**
   ```powershell
   cd "d:\Smstr 5\Perograman Web Berbasis Framwork\Sistem Distribusi Hasil Panen dari Petani ke Pengepul Berbasis Laravel"
   copy .env.example .env
   ```

2. **Edit file `.env`:**
   ```
   DB_DATABASE=distribusi_panen
   DB_USERNAME=root
   DB_PASSWORD=
   ```

3. **Generate Application Key:**
   ```powershell
   php artisan key:generate
   ```

### Step 3: Setup Database

```powershell
# Jalankan migrasi
php artisan migrate

# (Opsional) Jalankan seeder untuk data sample
php artisan db:seed
```

### Step 4: Jalankan Aplikasi

```powershell
# Menggunakan PHP built-in server
php artisan serve

# Aplikasi akan berjalan di: http://localhost:8000
```

---

## Penggunaan Aplikasi

### 1. Registrasi Pengguna Baru

**Path:** Home → Register

#### Untuk Petani:
1. Klik "Daftar sebagai Petani"
2. Isi form dengan data:
   - Nama Lengkap
   - Email (unik, belum terdaftar)
   - Nomor Telepon
   - Alamat lengkap
   - Password (min 8 karakter)
3. Klik "Daftar"

#### Untuk Pengepul:
1. Klik "Daftar sebagai Pengepul"
2. Isi form yang sama dengan memilih tipe "Pengepul"
3. Klik "Daftar"

### 2. Login ke Sistem

**Path:** Login

1. Masukkan email dan password
2. Klik "Login"
3. Sistem akan mengarahkan ke dashboard sesuai role

---

## DASHBOARD PETANI

### Menu Utama
- 📊 Dashboard
- 🚜 Hasil Panen

### Fitur Utama

#### A. Melihat Statistik
Di halaman Dashboard, petani bisa melihat:
- Total hasil panen
- Jumlah siap diambil
- Jumlah sudah didistribusi
- Total nilai hasil panen

#### B. Menambah Hasil Panen

1. Klik menu **"Hasil Panen"** → **"+ Tambah Hasil Panen"**
2. Isi form:
   | Field | Contoh |
   |-------|--------|
   | Jenis Produk | Padi, Jagung, Cabai |
   | Jumlah | 1000 |
   | Unit | Kg, Ton, Ikat |
   | Tanggal Panen | 2024-12-05 |
   | Harga per Unit | 5000 |
   | Lokasi Panen | Desa Sukamaju |
   | Deskripsi | (Opsional) |

3. Klik **"Simpan Hasil Panen"**

#### C. Melihat Detail Hasil Panen

1. Di menu Hasil Panen, klik tombol **"Lihat"** pada hasil panen yang ingin dilihat
2. Akan menampilkan:
   - Detail lengkap hasil panen
   - Informasi distribusi terkait
   - Tombol edit/hapus (jika status "Siap Diambil")

#### D. Edit Hasil Panen

1. Klik **"Edit"** pada halaman detail
2. Ubah data yang ingin diubah
3. Klik **"Update Hasil Panen"**

**Catatan:** Hanya hasil panen dengan status "Siap Diambil" yang bisa diedit/dihapus

#### E. Tracking Pembayaran

1. Lihat di menu Hasil Panen
2. Setiap hasil panen akan menunjukkan:
   - Status distribusi
   - Informasi pengepul yang mengambil
   - Tanggal pengambilan

---

## DASHBOARD PENGEPUL

### Menu Utama
- 📊 Dashboard
- 🚚 Distribusi
- 💰 Transaksi

### Fitur Utama

#### A. Melihat Statistik
- Total distribusi
- Jumlah menunggu
- Jumlah terkirim
- Total kuantitas

#### B. Membuat Distribusi Baru

1. Klik **"Distribusi"** → **"+ Buat Distribusi"**
2. Isi form:
   | Field | Keterangan |
   |-------|-----------|
   | Pilih Hasil Panen | Dropdown hasil panen yang ready |
   | Jumlah Distribusi | ≤ stok tersedia |
   | Tanggal Distribusi | Kapan pengambilan |
   | Lokasi Pengambilan | Lokasi petani |
   | Lokasi Pengiriman | Tujuan pengepul |
   | Harga per Unit | Harga negosiasi |
   | Catatan | (Opsional) |

3. Klik **"Buat Distribusi"**

**Informasi Stok:** Sistem otomatis menampilkan stok tersedia saat pilih hasil panen

#### C. Update Status Distribusi

1. Di menu Distribusi, klik **"Edit"** pada distribusi
2. Ubah status:
   - ⏳ **Menunggu Pengambilan** - Menunggu untuk diambil petani
   - 🚚 **Dalam Perjalanan** - Sedang dalam pengiriman
   - ✓ **Terkirim** - Sudah sampai tujuan
3. Tambah catatan jika perlu
4. Klik **"Update Status"**

#### D. Membuat Transaksi Pembayaran

1. Klik **"Transaksi"** → **"+ Buat Transaksi"**
2. Isi form:
   | Field | Pilihan |
   |-------|--------|
   | Pilih Distribusi | Hanya distribusi dengan status "Terkirim" |
   | Tipe Transaksi | Pembayaran / Pengembalian |
   | Jumlah | Auto-fill dari total distribusi |
   | Metode Pembayaran | Tunai, Transfer, Cek, Cicilan |
   | Catatan | (Opsional) |

3. Klik **"Buat Transaksi"**

#### E. Edit Transaksi

1. Di menu Transaksi, klik **"Edit"**
2. Ubah data transaksi
3. Klik **"Update Transaksi"**

#### F. Melihat Report

1. Di halaman Transaksi bisa melihat:
   - List semua transaksi
   - Petani penerima
   - Total pembayaran per petani
   - Metode pembayaran
   - Status transaksi

---

## DASHBOARD ADMIN

### Menu Utama
- 📊 Dashboard
- 🚜 Semua Hasil Panen
- 🚚 Semua Distribusi
- 💰 Semua Transaksi

### Fitur Utama

#### A. Monitoring Sistem
- Total pengguna (Petani + Pengepul)
- Breakdown per role
- Total hasil panen di sistem
- Status distribusi keseluruhan

#### B. Kelola Data
Admin bisa melihat, edit, dan hapus:
- Semua hasil panen (dengan override)
- Semua distribusi
- Semua transaksi
- Daftar semua pengguna

---

## Data Flow & Workflow

```
┌─────────────┐
│   PETANI    │
└──────┬──────┘
       │
       ├─> Mendaftar akun
       ├─> Login
       └─> Menambah hasil panen (Jenis, Jumlah, Harga)
              │
              ▼
       Status: "Siap Diambil"
              │
              │
┌─────────────┴──────────────┐
│                            │
▼                            ▼
┌──────────────┐      ┌──────────────┐
│   PENGEPUL   │      │     ADMIN    │
└──────┬───────┘      └──────┬───────┘
       │                     │
       ├─> Lihat hasil panen │
       ├─> Buat distribusi   ├─> Monitoring semua data
       ├─> Update status     ├─> Kelola pengguna
       ├─> Buat transaksi    └─> Report keseluruhan
       ├─> Catat pembayaran
       │
       ├─> Status: "Dalam Perjalanan"
       ├─> Status: "Terkirim"
       └─> Catat Pembayaran Petani
              │
              ▼
    Hasil Panen Status: "Distributed"
```

---

## Status Definitions

### Status Hasil Panen
- **Siap Diambil (Ready)**: Baru ditambahkan, menunggu diambil pengepul
- **Sudah Didistribusi (Distributed)**: Seluruh atau sebagian sudah diambil
- **Terjual (Sold)**: Sudah dijual akhir

### Status Distribusi
- **Menunggu Pengambilan (Pending)**: Baru dibuat, menunggu pengambilan
- **Dalam Perjalanan (In Transit)**: Sedang dikirim ke lokasi tujuan
- **Terkirim (Delivered)**: Sudah sampai di lokasi tujuan

### Status Transaksi
- **Menunggu (Pending)**: Dibuat tapi belum dikonfirmasi selesai
- **Selesai (Completed)**: Transaksi sudah final
- **Dibatalkan (Cancelled)**: Transaksi dibatalkan

---

## Troubleshooting

### Error: "SQLSTATE[HY000]: General error: 1030"
**Solusi:**
```powershell
php artisan cache:clear
php artisan config:clear
php artisan migrate:refresh
```

### Error: "Class 'PDO' not found"
**Solusi:** Install extension PHP PDO di `php.ini`:
```ini
extension=pdo_mysql
```

### Error: "Unauthenticated" setelah login
**Solusi:**
```powershell
php artisan cache:clear
php artisan session:clear
```

### Database tidak terkoneksi
**Cek:**
1. MySQL service running
2. Database `distribusi_panen` sudah dibuat
3. File `.env` sudah dikonfigurasi dengan benar
4. Username & password MySQL sesuai

### Halaman blank atau error 500
**Solusi:**
```powershell
php artisan config:cache
php artisan route:cache
php artisan view:clear
```

---

## Tips & Tricks

### 1. Reset Password
Jika lupa password, hubungi admin untuk reset atau buat akun baru.

### 2. Backup Data
Backup database secara berkala:
```powershell
mysqldump -u root -p distribusi_panen > backup.sql
```

### 3. Optimasi Performance
- Clear cache berkala: `php artisan cache:clear`
- Optimize database: `php artisan tinker` → `DB::statement('OPTIMIZE TABLE ...')`

### 4. Export Data
Gunakan fitur Export dari halaman list untuk export ke CSV/Excel

---

## Keyboard Shortcuts

| Shortcut | Fungsi |
|----------|--------|
| Ctrl + S | Submit form (di beberapa browser) |
| Enter | Klik button yang active |
| Tab | Navigate antar field |
| Escape | Batal/Kembali |

---

## Support & Help

Untuk bantuan lebih lanjut:
- 📧 Email: support@distribusi-panen.local
- 📱 Hubungi: Tim Support
- 📖 Dokumentasi: Lihat README.md

---

**Last Updated:** December 2024
**Version:** 1.0.0
