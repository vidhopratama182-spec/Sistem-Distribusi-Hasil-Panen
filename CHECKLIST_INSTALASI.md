# ✅ CHECKLIST INSTALASI DAN DEPLOYMENT

## 📋 Pre-Installation Checklist

### System Requirements
- [ ] PHP 8.1+ terinstall
- [ ] MySQL 5.7+ terinstall dan running
- [ ] Composer terinstall
- [ ] Text Editor/IDE (VS Code, PHPStorm, dll)
- [ ] Command line / Terminal access

### Verifikasi Command
```powershell
php -v
mysql --version
composer -v
```

---

## 🚀 Installation Checklist

### Step 1: Persiapan
- [ ] Download/clone project
- [ ] Extract ke folder yang diinginkan
- [ ] Buka Command Prompt/Terminal di folder project

### Step 2: Install Dependencies
- [ ] Run: `composer install`
- [ ] Wait hingga selesai (2-5 menit)
- [ ] Pastikan tidak ada error

### Step 3: Environment Setup
- [ ] Copy `.env.example` ke `.env`
- [ ] Edit `.env` - set database name ke `distribusi_panen`
- [ ] Set DB_USERNAME ke `root` (atau user MySQL Anda)
- [ ] Set DB_PASSWORD (kosong jika default)

### Step 4: Generate Key
- [ ] Run: `php artisan key:generate`
- [ ] Pastikan ada output "Application key set successfully"

### Step 5: Database Setup
- [ ] Buka MySQL Command Line
- [ ] Create database: `CREATE DATABASE distribusi_panen;`
- [ ] Run migrations: `php artisan migrate`
- [ ] Pastikan semua table terbuat

### Step 6: (Opsional) Seed Data
- [ ] Run: `php artisan db:seed`
- [ ] Lihat sample data yang dibuat
- [ ] Credentials sudah ditampilkan di console

---

## ✅ Verification Checklist

Pastikan aplikasi berjalan dengan benar:

### Database Verification
- [ ] MySQL running (`mysql -u root` berhasil)
- [ ] Database `distribusi_panen` ada
- [ ] 4 tables ada: users, harvests, distributions, transactions

### Application Startup
- [ ] Run: `php artisan serve`
- [ ] Aplikasi running di http://localhost:8000
- [ ] Tidak ada error di console

### Website Access
- [ ] Buka http://localhost:8000 di browser
- [ ] Halaman home loading dengan baik
- [ ] Logo dan styling terlihat

### Authentication
- [ ] Klik Login/Register
- [ ] Form tampil dengan baik
- [ ] Bisa register akun baru
- [ ] Bisa login dengan akun yang baru dibuat

### Dashboard Access
- [ ] Login berhasil
- [ ] Redirect ke dashboard sesuai role
- [ ] Sidebar dan menu tampil
- [ ] Bisa navigate ke halaman lain

### CRUD Operations
- [ ] (Petani) Bisa tambah hasil panen
- [ ] (Petani) Bisa edit hasil panen
- [ ] (Petani) Bisa lihat hasil panen
- [ ] (Pengepul) Bisa buat distribusi
- [ ] (Pengepul) Bisa update status distribusi
- [ ] (Pengepul) Bisa buat transaksi

---

## 🔧 Configuration Checklist

### .env File Settings
```
APP_NAME=Sistem Distribusi Hasil Panen ✅
APP_ENV=local ✅
APP_DEBUG=true ✅
APP_URL=http://localhost:8000 ✅

DB_CONNECTION=mysql ✅
DB_HOST=127.0.0.1 ✅
DB_PORT=3306 ✅
DB_DATABASE=distribusi_panen ✅
DB_USERNAME=root ✅
DB_PASSWORD= ✅
```

### Laravel Configuration
- [ ] `php artisan config:clear` - Clear cached config
- [ ] `php artisan cache:clear` - Clear cache
- [ ] `php artisan route:cache` - Cache routes (production)
- [ ] `php artisan view:clear` - Clear compiled views

---

## 🔐 Security Checklist

### Before Going Live
- [ ] APP_DEBUG=false (set di production)
- [ ] APP_ENV=production
- [ ] Ganti APP_KEY jika perlu
- [ ] Set secure database credentials
- [ ] Enable HTTPS on server
- [ ] Set proper file permissions
- [ ] Hide .env file dari public access
- [ ] Update error logging

### User Management
- [ ] Buat admin account
- [ ] Set strong password untuk admin
- [ ] Delete default users jika ada
- [ ] Test role-based access control

---

## 📊 Testing Checklist

### Functional Testing
- [ ] **Petani dapat:**
  - [ ] Register sebagai petani
  - [ ] Login
  - [ ] Tambah hasil panen
  - [ ] Edit hasil panen sendiri
  - [ ] Lihat hasil panen
  - [ ] Akses dashboard

- [ ] **Pengepul dapat:**
  - [ ] Register sebagai pengepul
  - [ ] Login
  - [ ] Melihat hasil panen ready
  - [ ] Buat distribusi
  - [ ] Update status distribusi
  - [ ] Buat transaksi
  - [ ] Akses dashboard

- [ ] **Admin dapat:**
  - [ ] Login sebagai admin
  - [ ] Lihat semua users
  - [ ] Lihat semua harvest
  - [ ] Lihat semua distributions
  - [ ] Lihat semua transactions
  - [ ] Akses admin dashboard

### Data Validation
- [ ] Form tidak bisa submit kosong
- [ ] Email validation works
- [ ] Password confirmation works
- [ ] Numeric fields hanya terima angka
- [ ] Duplikasi email tidak bisa register

### Error Handling
- [ ] 404 error page tampil
- [ ] 403 forbidden page tampil
- [ ] Validation errors ditampilkan
- [ ] Session timeout works
- [ ] Database connection error ditangani

---

## 📁 File Structure Verification

Pastikan struktur folder correct:

```
project-folder/
├── app/
│   ├── Http/Controllers/ ✅
│   └── Models/ ✅
├── database/
│   └── migrations/ ✅
├── resources/
│   └── views/ ✅
├── routes/
│   └── web.php ✅
├── config/ ✅
├── .env ✅
├── composer.json ✅
└── README.md ✅
```

---

## 🐛 Troubleshooting Checklist

### Application tidak bisa akses
- [ ] Check MySQL running: `mysql -u root`
- [ ] Check .env DB_DATABASE, USERNAME, PASSWORD
- [ ] Run: `php artisan migrate:refresh`
- [ ] Clear cache: `php artisan cache:clear`

### Database error
- [ ] Check MySQL connection
- [ ] Check database exists: `show databases;`
- [ ] Check table exists: `show tables;`
- [ ] Run migrations: `php artisan migrate`

### Login tidak works
- [ ] Check users table ada data
- [ ] Check password hashing (bcrypt)
- [ ] Clear sessions: `php artisan session:clear`
- [ ] Clear cache: `php artisan cache:clear`

### Page blank / 500 error
- [ ] Check Laravel logs: `storage/logs/laravel.log`
- [ ] Run: `php artisan config:cache`
- [ ] Run: `php artisan route:cache`
- [ ] Run: `php artisan view:clear`

### Migrasi failed
- [ ] Check MySQL error
- [ ] Pastikan table name unik
- [ ] Check foreign key constraints
- [ ] Run: `php artisan migrate:refresh`

---

## 📈 Performance Optimization

### Before Production
- [ ] Enable query caching
- [ ] Optimize database indexes
- [ ] Minify CSS/JS assets
- [ ] Enable gzip compression
- [ ] Setup CDN for static assets
- [ ] Enable Laravel query logging
- [ ] Monitor database queries

### Cache Configuration
- [ ] Set CACHE_DRIVER to redis/memcached
- [ ] Clear cache regularly
- [ ] Setup cache tagging

---

## 📱 Browser Compatibility

Test di browser:
- [ ] Chrome (latest)
- [ ] Firefox (latest)
- [ ] Safari (latest)
- [ ] Edge (latest)
- [ ] Mobile Chrome
- [ ] Mobile Safari

---

## 🌐 Deployment Checklist

### Server Setup
- [ ] VPS/Hosting account ready
- [ ] SSH access configured
- [ ] PHP 8.1+ installed
- [ ] MySQL installed
- [ ] Composer installed
- [ ] Git installed

### Deployment Steps
- [ ] Clone repository ke server
- [ ] Install composer dependencies
- [ ] Setup .env file
- [ ] Generate app key
- [ ] Run migrations
- [ ] Set file permissions (755 for folders, 644 for files)
- [ ] Setup web server (Apache/Nginx)
- [ ] Configure SSL certificate
- [ ] Setup automatic backups

### Post-Deployment
- [ ] Test all features live
- [ ] Monitor application logs
- [ ] Setup monitoring tools
- [ ] Setup automated backups
- [ ] Configure email sending

---

## 📞 Support & Documentation

Jika ada masalah:
1. [ ] Baca README.md
2. [ ] Baca PANDUAN_PENGGUNAAN.md
3. [ ] Baca DOKUMENTASI_TEKNIS.md
4. [ ] Check logs di `storage/logs/`
5. [ ] Test di local environment dulu

---

## ✨ Final Checklist

- [ ] Semua files ada
- [ ] Semua dependencies installed
- [ ] Database configured
- [ ] Migrations ran successfully
- [ ] Sample data seeded
- [ ] Application running
- [ ] All pages accessible
- [ ] Authentication works
- [ ] CRUD operations works
- [ ] No errors di console
- [ ] No errors di logs
- [ ] Ready for use! 🎉

---

**Jika semua checklist sudah ✅, aplikasi siap digunakan!**

---

Date: December 2024
Version: 1.0.0
Status: Ready to Deploy ✅
