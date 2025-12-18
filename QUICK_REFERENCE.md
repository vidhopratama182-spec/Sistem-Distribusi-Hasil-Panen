# ⚡ QUICK REFERENCE GUIDE

## 🚀 Quick Start (Copy & Paste)

### Windows Users
```batch
REM 1. Install
composer install

REM 2. Setup
copy .env.example .env
php artisan key:generate
php artisan migrate

REM 3. Run
php artisan serve

REM 4. Open browser to http://localhost:8000
```

### Linux/Mac Users
```bash
# 1. Install
composer install

# 2. Setup
cp .env.example .env
php artisan key:generate
php artisan migrate

# 3. Run
php artisan serve

# 4. Open browser to http://localhost:8000
```

---

## 👤 Default Test Accounts (Setelah db:seed)

```
Admin:
- Email: admin@distribusi-panen.local
- Password: password123

Farmer:
- Email: budi@petani.local
- Password: password123

Collector:
- Email: maju-jaya@pengepul.local
- Password: password123
```

---

## 📁 Key Files Location

| File | Location | Purpose |
|------|----------|---------|
| Routes | `routes/web.php` | URL definitions |
| Controllers | `app/Http/Controllers/` | Business logic |
| Models | `app/Models/` | Database models |
| Views | `resources/views/` | HTML templates |
| Database | `database/migrations/` | Schema |
| Config | `.env` | Environment config |

---

## 🎯 Main Routes

```
Authentication:
GET   /                 → Home page
GET   /login            → Login form
POST  /login            → Process login
GET   /register         → Register form
POST  /register         → Process register
POST  /logout           → Logout

Harvest (Hasil Panen):
GET   /harvest                 → List
GET   /harvest/create          → Create form
POST  /harvest                 → Store
GET   /harvest/{id}            → Detail
GET   /harvest/{id}/edit       → Edit form
PUT   /harvest/{id}            → Update
DELETE /harvest/{id}           → Delete

Distribution (Distribusi):
GET   /distribution                 → List
GET   /distribution/create          → Create form
POST  /distribution                 → Store
GET   /distribution/{id}            → Detail
GET   /distribution/{id}/edit       → Edit form
PUT   /distribution/{id}            → Update
DELETE /distribution/{id}           → Delete

Transaction (Transaksi):
GET   /transaction                 → List
GET   /transaction/create          → Create form
POST  /transaction                 → Store
GET   /transaction/{id}            → Detail
GET   /transaction/{id}/edit       → Edit form
PUT   /transaction/{id}            → Update
DELETE /transaction/{id}           → Delete
```

---

## 🛠️ Common Commands

```bash
# Clear cache & config
php artisan cache:clear
php artisan config:clear
php artisan route:cache
php artisan view:clear

# Database
php artisan migrate
php artisan migrate:refresh
php artisan db:seed
php artisan migrate:fresh --seed

# Testing
php artisan test
php artisan test --filter=TestName

# Tinker (Interactive)
php artisan tinker

# Serve
php artisan serve --port=8000
php artisan serve --host=0.0.0.0 --port=8000
```

---

## 📊 Database Tables

```sql
-- Users (Petani, Pengepul, Admin)
users
  - id, name, email, password, phone, address, role, status

-- Hasil Panen
harvests
  - id, farmer_id, product_type, quantity, unit, harvest_date, 
    location, status, price_per_unit

-- Distribusi
distributions
  - id, harvest_id, collector_id, quantity_distributed, 
    distribution_date, location_pickup, location_delivery, status, price_per_unit

-- Transaksi
transactions
  - id, distribution_id, farmer_id, collector_id, amount, 
    transaction_type, payment_method, status
```

---

## 🔐 User Roles

| Role | Can Create | Can Edit Own | Can View |
|------|-----------|--------------|----------|
| Petani | Harvest | Harvest | Own Harvest |
| Pengepul | Distribution, Transaction | Own Data | All Ready Harvest |
| Admin | Everything | Everything | Everything |

---

## 🎨 HTML Structure

```blade
@extends('layout')
@section('title', 'Page Title')
@section('content')
  <!-- Your content here -->
@endsection
```

---

## 💾 Model Relationships

```php
// User Model
User::find(1)->harvest()          // Get user's harvests
User::find(1)->distributions()    // Get user's distributions

// Harvest Model
Harvest::find(1)->farmer()        // Get farmer
Harvest::find(1)->distributions() // Get distributions

// Distribution Model
Distribution::find(1)->harvest()  // Get harvest
Distribution::find(1)->collector()// Get collector

// Transaction Model
Transaction::find(1)->distribution() // Get distribution
Transaction::find(1)->farmer()       // Get farmer
Transaction::find(1)->collector()    // Get collector
```

---

## 🔍 Query Examples

```php
// In Controller or Tinker
$harvests = Harvest::where('status', 'ready')->get();
$pending = Distribution::where('status', 'pending')->count();
$farmer = User::where('email', 'budi@petani.local')->first();
$total = Transaction::where('status', 'completed')->sum('amount');

// Relationships
$harvest = Harvest::with('farmer', 'distributions')->find(1);
$user = User::with('harvest')->find(1);
```

---

## 🌐 Environment Variables

```env
# App
APP_NAME=Sistem Distribusi Hasil Panen
APP_ENV=local
APP_DEBUG=true
APP_URL=http://localhost:8000

# Database
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=distribusi_panen
DB_USERNAME=root
DB_PASSWORD=
```

---

## 📱 Browser Access

```
Local:      http://localhost:8000
LAN:        http://{your-ip}:8000
Production: http://domain.com
```

---

## ⚠️ Common Issues & Quick Fix

```bash
# 404 Page Not Found
php artisan route:clear

# Database Connection Error
# Check .env file DB settings
php artisan migrate

# Class not found error
composer dump-autoload

# Blank page / 500 error
php artisan config:clear
php artisan cache:clear
tail -f storage/logs/laravel.log

# Session issues
php artisan session:clear
php artisan cache:clear
```

---

## 📝 Example Workflow

### Petani Workflow
```
1. Register as Petani
2. Login
3. Go to "Hasil Panen"
4. Click "+ Tambah Hasil Panen"
5. Fill form (Jenis, Jumlah, Tanggal, Harga)
6. Submit
7. View in list with status "Siap Diambil"
```

### Pengepul Workflow
```
1. Register as Pengepul
2. Login
3. Go to "Distribusi"
4. Click "+ Buat Distribusi"
5. Select Harvest from Petani
6. Fill distribution form (Lokasi Pickup, Delivery, dll)
7. Submit
8. Edit status (Pending → In Transit → Delivered)
9. Go to "Transaksi"
10. Create payment record
```

---

## 🖥️ File Editing Tips

### Adding New Column to Migration
```php
Schema::table('harvests', function (Blueprint $table) {
    $table->string('new_column')->nullable();
});
```

### Adding New Route
```php
Route::get('new-route', [ControllerName::class, 'methodName']);
```

### Adding New View
```php
return view('folder.view', compact('data'));
```

---

## 📊 Statistics Query

```php
// In Artisan Tinker
$total_users = \App\Models\User::count();
$total_harvest = \App\Models\Harvest::count();
$total_distributed = \App\Models\Distribution::sum('quantity_distributed');
$total_revenue = \App\Models\Transaction::sum('amount');
```

---

## 🎯 Useful URL Patterns

```
Index:  /resource
Create: /resource/create
Store:  /resource (POST)
Show:   /resource/{id}
Edit:   /resource/{id}/edit
Update: /resource/{id} (PUT)
Delete: /resource/{id} (DELETE)
```

---

## 🔧 Development Tools

**Recommended Extensions for VS Code:**
- PHP Intelephense
- Laravel Extension Pack
- Thunder Client / REST Client
- MySQL / MariaDB
- Git Graph

**Browser DevTools:**
- F12 or Right-click → Inspect
- Check Network, Console, Storage tabs

---

## 📚 Documentation Links

| Document | Purpose |
|----------|---------|
| README.md | Project overview |
| PANDUAN_PENGGUNAAN.md | User guide |
| DOKUMENTASI_TEKNIS.md | Technical docs |
| CHECKLIST_INSTALASI.md | Installation guide |
| DAFTAR_FILE.md | File listing |
| RINGKASAN_LENGKAP.md | Complete summary |
| FINAL_STATUS.md | Project status |

---

## 💡 Best Practices

✅ Always validate user input
✅ Use relationships instead of manual queries
✅ Clear cache after changes
✅ Check logs for errors
✅ Use transactions for important operations
✅ Test locally before production
✅ Backup database regularly

---

## 🚨 Never Forget

✅ Set APP_DEBUG=false in production
✅ Use HTTPS on production
✅ Hide .env file
✅ Use strong passwords
✅ Backup database
✅ Monitor logs
✅ Update dependencies

---

**Quick Reference v1.0 - December 2024**

Happy coding! 🎉
