# DAFTAR FILE SISTEM DISTRIBUSI HASIL PANEN

## 📁 Struktur Proyek

```
Sistem Distribusi Hasil Panen dari Petani ke Pengepul Berbasis Laravel/
│
├── 📄 README.md                                (Dokumentasi utama)
├── 📄 PANDUAN_PENGGUNAAN.md                   (Panduan user lengkap)
├── 📄 DOKUMENTASI_TEKNIS.md                   (Dokumentasi teknis)
├── 📄 DAFTAR_FILE.md                          (File ini)
├── 📄 composer.json                           (Dependency management)
├── 📄 .env.example                            (Environment template)
├── 📄 .env                                    (Environment config - local)
│
├── 📁 app/
│   ├── 📁 Http/
│   │   ├── 📁 Controllers/
│   │   │   ├── AuthController.php             (Autentikasi & login)
│   │   │   ├── HarvestController.php          (Manajemen hasil panen)
│   │   │   ├── DistributionController.php     (Manajemen distribusi)
│   │   │   └── TransactionController.php      (Manajemen transaksi)
│   │   └── 📁 Middleware/
│   │       └── CheckRole.php                  (Role-based access control)
│   │
│   └── 📁 Models/
│       ├── User.php                           (Model user)
│       ├── Harvest.php                        (Model hasil panen)
│       ├── Distribution.php                   (Model distribusi)
│       └── Transaction.php                    (Model transaksi)
│
├── 📁 database/
│   └── 📁 migrations/
│       ├── 2024_01_01_000001_create_users_table.php
│       ├── 2024_01_01_000002_create_harvests_table.php
│       ├── 2024_01_01_000003_create_distributions_table.php
│       └── 2024_01_01_000004_create_transactions_table.php
│
├── 📁 resources/
│   └── 📁 views/
│       ├── 📄 layout.blade.php                (Master layout template)
│       ├── 📄 welcome.blade.php               (Home page)
│       │
│       ├── 📁 auth/
│       │   ├── login.blade.php                (Form login)
│       │   └── register.blade.php             (Form registrasi)
│       │
│       ├── 📁 petani/
│       │   └── dashboard.blade.php            (Dashboard petani)
│       │
│       ├── 📁 pengepul/
│       │   └── dashboard.blade.php            (Dashboard pengepul)
│       │
│       ├── 📁 admin/
│       │   └── dashboard.blade.php            (Dashboard admin)
│       │
│       ├── 📁 harvest/
│       │   ├── index.blade.php                (List hasil panen)
│       │   ├── create.blade.php               (Form tambah hasil panen)
│       │   ├── show.blade.php                 (Detail hasil panen)
│       │   └── edit.blade.php                 (Form edit hasil panen)
│       │
│       ├── 📁 distribution/
│       │   ├── index.blade.php                (List distribusi)
│       │   ├── create.blade.php               (Form buat distribusi)
│       │   ├── show.blade.php                 (Detail distribusi)
│       │   └── edit.blade.php                 (Form edit status)
│       │
│       └── 📁 transaction/
│           ├── index.blade.php                (List transaksi)
│           ├── create.blade.php               (Form buat transaksi)
│           ├── show.blade.php                 (Detail transaksi)
│           └── edit.blade.php                 (Form edit transaksi)
│
├── 📁 routes/
│   └── web.php                                (Web routes definition)
│
├── 📁 config/
│   └── app_config.php                         (App configuration)
│
├── 📁 public/
│   ├── 📁 css/                                (CSS files)
│   ├── 📁 js/                                 (JavaScript files)
│   └── index.php                              (Entry point)
│
└── 📁 storage/
    ├── logs/                                  (Log files)
    └── app/                                   (Uploaded files)
```

## 📝 Penjelasan File

### Root Files
| File | Fungsi |
|------|--------|
| README.md | Dokumentasi utama proyek |
| PANDUAN_PENGGUNAAN.md | Panduan lengkap penggunaan aplikasi |
| DOKUMENTASI_TEKNIS.md | Dokumentasi teknis & architecture |
| DAFTAR_FILE.md | Daftar file (file ini) |
| composer.json | Manajemen dependency PHP |
| .env.example | Template file environment |

### Controllers (app/Http/Controllers/)
| Controller | Fungsi |
|------------|--------|
| AuthController.php | Handle login, register, logout |
| HarvestController.php | CRUD hasil panen |
| DistributionController.php | CRUD distribusi |
| TransactionController.php | CRUD transaksi |

### Models (app/Models/)
| Model | Fungsi |
|-------|--------|
| User.php | User model (Petani, Pengepul, Admin) |
| Harvest.php | Hasil panen model |
| Distribution.php | Distribusi model |
| Transaction.php | Transaksi pembayaran model |

### Database Migrations (database/migrations/)
| File | Fungsi |
|------|--------|
| ...create_users_table.php | Create tabel users |
| ...create_harvests_table.php | Create tabel harvests |
| ...create_distributions_table.php | Create tabel distributions |
| ...create_transactions_table.php | Create tabel transactions |

### Views (resources/views/)

#### Layout & Static Pages
- **layout.blade.php**: Master template dengan navbar dan sidebar
- **welcome.blade.php**: Halaman home/welcome

#### Authentication Views (auth/)
- **login.blade.php**: Form login
- **register.blade.php**: Form registrasi

#### Dashboard Views
- **petani/dashboard.blade.php**: Dashboard untuk petani
- **pengepul/dashboard.blade.php**: Dashboard untuk pengepul
- **admin/dashboard.blade.php**: Dashboard untuk admin

#### Harvest Views (harvest/)
- **index.blade.php**: List semua hasil panen
- **create.blade.php**: Form tambah hasil panen baru
- **show.blade.php**: Detail hasil panen
- **edit.blade.php**: Form edit hasil panen

#### Distribution Views (distribution/)
- **index.blade.php**: List distribusi
- **create.blade.php**: Form buat distribusi
- **show.blade.php**: Detail distribusi
- **edit.blade.php**: Form edit status distribusi

#### Transaction Views (transaction/)
- **index.blade.php**: List transaksi
- **create.blade.php**: Form buat transaksi
- **show.blade.php**: Detail transaksi
- **edit.blade.php**: Form edit transaksi

### Routes (routes/web.php)
Mendefinisikan semua route aplikasi:
- Public routes: home, login, register
- Protected routes: harvest, distribution, transaction (memerlukan login)
- Resource routes: CRUD untuk harvest, distribution, transaction

### Configuration (config/app_config.php)
Konfigurasi aplikasi:
- App name & version
- Status definitions
- Role definitions

## 🔐 User Roles & Permissions

### 1. Petani (Farmer)
**Izin:**
- ✅ Register & Login
- ✅ Tambah hasil panen
- ✅ Edit hasil panen sendiri (status 'ready')
- ✅ Hapus hasil panen sendiri (status 'ready')
- ✅ Lihat semua hasil panen
- ✅ Lihat distribusi hasil panen sendiri
- ✅ Lihat dashboard statistik

**Akses Menu:**
- Dashboard
- Hasil Panen

### 2. Pengepul (Collector)
**Izin:**
- ✅ Register & Login
- ✅ Lihat semua hasil panen yang ready
- ✅ Buat distribusi baru
- ✅ Edit distribusi sendiri
- ✅ Update status distribusi
- ✅ Buat transaksi pembayaran
- ✅ Edit transaksi sendiri
- ✅ Lihat dashboard statistik

**Akses Menu:**
- Dashboard
- Distribusi
- Transaksi

### 3. Admin
**Izin:**
- ✅ Akses penuh ke semua fitur
- ✅ Lihat semua pengguna
- ✅ Lihat semua hasil panen
- ✅ Lihat semua distribusi
- ✅ Lihat semua transaksi
- ✅ Edit/hapus data apapun
- ✅ Lihat dashboard statistik keseluruhan

**Akses Menu:**
- Dashboard
- Semua Hasil Panen
- Semua Distribusi
- Semua Transaksi

## 📊 Database Tables

### users
- Menyimpan data pengguna
- Fields: id, name, email, password, phone, address, role, status, timestamps

### harvests
- Menyimpan data hasil panen dari petani
- Fields: id, farmer_id, product_type, quantity, unit, harvest_date, location, description, status, price_per_unit, timestamps

### distributions
- Menyimpan data distribusi dari pengepul
- Fields: id, harvest_id, collector_id, quantity_distributed, distribution_date, location_pickup, location_delivery, status, notes, price_per_unit, timestamps

### transactions
- Menyimpan data transaksi pembayaran
- Fields: id, distribution_id, farmer_id, collector_id, amount, transaction_type, payment_method, transaction_date, status, notes, timestamps

## 🚀 Quick Start Commands

```powershell
# Instalasi dependencies
composer install

# Setup environment
copy .env.example .env
php artisan key:generate

# Database setup
php artisan migrate

# Run application
php artisan serve
```

## 📚 Fitur Utama

1. **Autentikasi & Registrasi**
   - Register sebagai Petani/Pengepul
   - Login dengan email & password
   - Role-based dashboard

2. **Manajemen Hasil Panen**
   - Petani bisa tambah/edit/hapus hasil panen
   - Tracking status hasil panen
   - Melihat distribusi terkait

3. **Manajemen Distribusi**
   - Pengepul bisa buat distribusi
   - Update status pengiriman
   - Tracking real-time

4. **Manajemen Transaksi**
   - Catat pembayaran ke petani
   - Support berbagai metode pembayaran
   - History transaksi lengkap

5. **Dashboard & Statistik**
   - Dashboard khusus per role
   - Statistik real-time
   - Report data penting

## 🔗 Relationships

```
User (1) ----> (many) Harvest
User (1) ----> (many) Distribution
Harvest (1) ----> (many) Distribution
Distribution (1) ----> (many) Transaction
User (1) ----> (many) Transaction (farmer)
User (1) ----> (many) Transaction (collector)
```

## 🛡️ Security Features

- ✅ Password encryption (bcrypt)
- ✅ CSRF token protection
- ✅ SQL injection prevention (Eloquent ORM)
- ✅ Authorization checks
- ✅ Input validation
- ✅ Secure session management

## 📞 Support

Untuk bantuan atau pertanyaan:
1. Baca PANDUAN_PENGGUNAAN.md
2. Baca DOKUMENTASI_TEKNIS.md
3. Hubungi tim support

---

**File Listing v1.0.0**
**Last Updated: December 2024**
