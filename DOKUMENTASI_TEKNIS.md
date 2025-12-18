# DOKUMENTASI TEKNIS - SISTEM DISTRIBUSI HASIL PANEN

## Architecture Overview

```
┌─────────────────────────────────────────────────────────────┐
│                    CLIENT (Browser)                         │
│                  - HTML/CSS/JavaScript                      │
└──────────────────────────┬──────────────────────────────────┘
                           │ HTTP Request/Response
                           ▼
┌─────────────────────────────────────────────────────────────┐
│                  LARAVEL APPLICATION                        │
│  ┌────────────────────────────────────────────────────────┐ │
│  │ Routes (web.php)                                       │ │
│  └─────────────────┬──────────────────────────────────────┘ │
│                   │                                         │
│  ┌────────────────▼──────────────────────────────────────┐ │
│  │ Controllers (Business Logic)                          │ │
│  │ - AuthController                                      │ │
│  │ - HarvestController                                   │ │
│  │ - DistributionController                              │ │
│  │ - TransactionController                               │ │
│  └─────────────────┬──────────────────────────────────────┘ │
│                   │                                         │
│  ┌────────────────▼──────────────────────────────────────┐ │
│  │ Models (Data Models)                                  │ │
│  │ - User                                                │ │
│  │ - Harvest                                             │ │
│  │ - Distribution                                        │ │
│  │ - Transaction                                         │ │
│  └─────────────────┬──────────────────────────────────────┘ │
│                   │ ORM (Eloquent)                         │
└───────────────────┼──────────────────────────────────────────┘
                    │
                    ▼
         ┌──────────────────────┐
         │   MySQL Database     │
         │                      │
         │ - users              │
         │ - harvests           │
         │ - distributions      │
         │ - transactions       │
         └──────────────────────┘
```

## Directory Structure

```
sistem-distribusi-panen/
├── app/
│   ├── Http/
│   │   ├── Controllers/
│   │   │   ├── AuthController.php
│   │   │   ├── HarvestController.php
│   │   │   ├── DistributionController.php
│   │   │   └── TransactionController.php
│   │   └── Middleware/
│   │       └── CheckRole.php
│   └── Models/
│       ├── User.php
│       ├── Harvest.php
│       ├── Distribution.php
│       └── Transaction.php
├── database/
│   └── migrations/
│       ├── 2024_01_01_000001_create_users_table.php
│       ├── 2024_01_01_000002_create_harvests_table.php
│       ├── 2024_01_01_000003_create_distributions_table.php
│       └── 2024_01_01_000004_create_transactions_table.php
├── resources/
│   └── views/
│       ├── layout.blade.php
│       ├── welcome.blade.php
│       ├── auth/
│       │   ├── login.blade.php
│       │   └── register.blade.php
│       ├── petani/
│       │   └── dashboard.blade.php
│       ├── pengepul/
│       │   └── dashboard.blade.php
│       ├── admin/
│       │   └── dashboard.blade.php
│       ├── harvest/
│       │   ├── index.blade.php
│       │   ├── create.blade.php
│       │   ├── show.blade.php
│       │   └── edit.blade.php
│       ├── distribution/
│       │   ├── index.blade.php
│       │   ├── create.blade.php
│       │   ├── show.blade.php
│       │   └── edit.blade.php
│       └── transaction/
│           ├── index.blade.php
│           ├── create.blade.php
│           ├── show.blade.php
│           └── edit.blade.php
├── routes/
│   └── web.php
├── config/
│   └── app_config.php
├── .env.example
├── composer.json
├── README.md
├── PANDUAN_PENGGUNAAN.md
└── DOKUMENTASI_TEKNIS.md
```

## Database Schema

### Users Table
```sql
CREATE TABLE users (
    id BIGINT UNSIGNED PRIMARY KEY AUTO_INCREMENT,
    name VARCHAR(255) NOT NULL,
    email VARCHAR(255) UNIQUE NOT NULL,
    email_verified_at TIMESTAMP NULL,
    password VARCHAR(255) NOT NULL,
    phone VARCHAR(20) NOT NULL,
    address TEXT NOT NULL,
    role ENUM('petani','pengepul','admin') DEFAULT 'petani',
    status ENUM('active','inactive') DEFAULT 'active',
    remember_token VARCHAR(100) NULL,
    created_at TIMESTAMP NULL,
    updated_at TIMESTAMP NULL
);
```

### Harvests Table
```sql
CREATE TABLE harvests (
    id BIGINT UNSIGNED PRIMARY KEY AUTO_INCREMENT,
    farmer_id BIGINT UNSIGNED NOT NULL,
    product_type VARCHAR(255) NOT NULL,
    quantity DECIMAL(10,2) NOT NULL,
    unit VARCHAR(255) NOT NULL,
    harvest_date DATETIME NOT NULL,
    location VARCHAR(255) NOT NULL,
    description TEXT NULL,
    status ENUM('ready','distributed','sold') DEFAULT 'ready',
    price_per_unit DECIMAL(10,2) NOT NULL,
    created_at TIMESTAMP NULL,
    updated_at TIMESTAMP NULL,
    FOREIGN KEY (farmer_id) REFERENCES users(id) ON DELETE CASCADE
);
```

### Distributions Table
```sql
CREATE TABLE distributions (
    id BIGINT UNSIGNED PRIMARY KEY AUTO_INCREMENT,
    harvest_id BIGINT UNSIGNED NOT NULL,
    collector_id BIGINT UNSIGNED NOT NULL,
    quantity_distributed DECIMAL(10,2) NOT NULL,
    distribution_date DATETIME NOT NULL,
    location_pickup VARCHAR(255) NOT NULL,
    location_delivery VARCHAR(255) NOT NULL,
    status ENUM('pending','in_transit','delivered') DEFAULT 'pending',
    notes TEXT NULL,
    price_per_unit DECIMAL(10,2) NOT NULL,
    created_at TIMESTAMP NULL,
    updated_at TIMESTAMP NULL,
    FOREIGN KEY (harvest_id) REFERENCES harvests(id) ON DELETE CASCADE,
    FOREIGN KEY (collector_id) REFERENCES users(id) ON DELETE CASCADE
);
```

### Transactions Table
```sql
CREATE TABLE transactions (
    id BIGINT UNSIGNED PRIMARY KEY AUTO_INCREMENT,
    distribution_id BIGINT UNSIGNED NOT NULL,
    farmer_id BIGINT UNSIGNED NOT NULL,
    collector_id BIGINT UNSIGNED NOT NULL,
    amount DECIMAL(12,2) NOT NULL,
    transaction_type ENUM('payment','refund') DEFAULT 'payment',
    payment_method VARCHAR(255) NOT NULL,
    transaction_date DATETIME NOT NULL,
    status ENUM('pending','completed','cancelled') DEFAULT 'pending',
    notes TEXT NULL,
    created_at TIMESTAMP NULL,
    updated_at TIMESTAMP NULL,
    FOREIGN KEY (distribution_id) REFERENCES distributions(id) ON DELETE CASCADE,
    FOREIGN KEY (farmer_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (collector_id) REFERENCES users(id) ON DELETE CASCADE
);
```

## Key Controllers

### AuthController
Menangani autentikasi pengguna
```php
- loginForm()        : Tampilkan form login
- login()            : Proses login
- registerForm()     : Tampilkan form register
- register()         : Proses registrasi
- logout()           : Proses logout
- dashboard()        : Redirect ke dashboard sesuai role
```

### HarvestController
CRUD untuk hasil panen
```php
- index()       : List hasil panen
- create()      : Form tambah hasil panen
- store()       : Simpan hasil panen baru
- show()        : Detail hasil panen
- edit()        : Form edit hasil panen
- update()      : Update hasil panen
- destroy()     : Hapus hasil panen
```

### DistributionController
CRUD untuk distribusi
```php
- index()           : List distribusi
- create()          : Form buat distribusi
- store()           : Simpan distribusi
- show()            : Detail distribusi
- edit()            : Form edit status
- update()          : Update distribusi
- updateStatus()    : Update status via AJAX
- destroy()         : Hapus distribusi
```

### TransactionController
CRUD untuk transaksi
```php
- index()       : List transaksi
- create()      : Form buat transaksi
- store()       : Simpan transaksi
- show()        : Detail transaksi
- edit()        : Form edit transaksi
- update()      : Update transaksi
- destroy()     : Hapus transaksi
```

## Models & Relationships

### User Model
```php
// Relationships
- harvest()         : hasMany Harvest
- distributions()   : hasMany Distribution

// Methods
- isPetani()        : Check if role is 'petani'
- isPengepul()      : Check if role is 'pengepul'
- isAdmin()         : Check if role is 'admin'
```

### Harvest Model
```php
// Relationships
- farmer()          : belongsTo User
- distributions()   : hasMany Distribution

// Attributes
- total_price       : quantity * price_per_unit
```

### Distribution Model
```php
// Relationships
- harvest()         : belongsTo Harvest
- collector()       : belongsTo User

// Attributes
- total_revenue     : quantity_distributed * price_per_unit
```

### Transaction Model
```php
// Relationships
- distribution()    : belongsTo Distribution
- farmer()          : belongsTo User
- collector()       : belongsTo User
```

## Validation Rules

### User Registration
```php
'name' => 'required|string|max:255',
'email' => 'required|string|email|unique:users',
'password' => 'required|string|min:8|confirmed',
'phone' => 'required|string|max:20',
'address' => 'required|string|max:500',
'role' => 'required|in:petani,pengepul',
```

### Harvest Creation
```php
'product_type' => 'required|string|max:100',
'quantity' => 'required|numeric|min:0.1',
'unit' => 'required|string|max:20',
'harvest_date' => 'required|date',
'location' => 'required|string|max:255',
'price_per_unit' => 'required|numeric|min:0',
```

### Distribution Creation
```php
'harvest_id' => 'required|exists:harvests,id',
'quantity_distributed' => 'required|numeric|min:0.1',
'distribution_date' => 'required|date',
'location_pickup' => 'required|string|max:255',
'location_delivery' => 'required|string|max:255',
'price_per_unit' => 'required|numeric|min:0',
```

### Transaction Creation
```php
'distribution_id' => 'required|exists:distributions,id',
'amount' => 'required|numeric|min:0',
'transaction_type' => 'required|in:payment,refund',
'payment_method' => 'required|string|max:100',
```

## Authorization Logic

### Petani
- Hanya bisa melihat hasil panen milik sendiri
- Hanya bisa edit/hapus hasil panen dengan status 'ready'
- Bisa melihat distribusi untuk hasil panen mereka

### Pengepul
- Hanya bisa membuat dan edit distribusi milik sendiri
- Hanya bisa membuat transaksi untuk distribusi milik sendiri
- Bisa melihat semua hasil panen yang ready

### Admin
- Akses full ke semua data
- Bisa override semua operasi

## API Endpoints

### Authentication Routes
```
GET    /                    - Home page
GET    /login               - Login form
POST   /login               - Process login
GET    /register            - Register form
POST   /register            - Process register
POST   /logout              - Logout
GET    /dashboard           - Dashboard (protected)
```

### Harvest Routes
```
GET    /harvest             - List harvests
GET    /harvest/create      - Create form
POST   /harvest             - Store harvest
GET    /harvest/{id}        - Show detail
GET    /harvest/{id}/edit   - Edit form
PUT    /harvest/{id}        - Update harvest
DELETE /harvest/{id}        - Delete harvest
```

### Distribution Routes
```
GET    /distribution             - List distributions
GET    /distribution/create      - Create form
POST   /distribution             - Store distribution
GET    /distribution/{id}        - Show detail
GET    /distribution/{id}/edit   - Edit form
PUT    /distribution/{id}        - Update distribution
PATCH  /distribution/{id}/...    - Update status
DELETE /distribution/{id}        - Delete distribution
```

### Transaction Routes
```
GET    /transaction             - List transactions
GET    /transaction/create      - Create form
POST   /transaction             - Store transaction
GET    /transaction/{id}        - Show detail
GET    /transaction/{id}/edit   - Edit form
PUT    /transaction/{id}        - Update transaction
DELETE /transaction/{id}        - Delete transaction
```

## Error Handling

### Common Errors & Solutions

#### 401 Unauthorized
User tidak logged in atau session expired
- Redirect ke login

#### 403 Forbidden
User tidak memiliki akses
- Check role dan ownership
- Return 403 error page

#### 404 Not Found
Resource tidak ditemukan
- Check ID di database
- Return 404 error page

#### 422 Unprocessable Entity
Validation error
- Return error messages ke form

#### 500 Internal Server Error
Server error
- Log error ke log file
- Show generic error message

## Security Best Practices

1. **Password Hashing**: Semua password di-hash dengan bcrypt
2. **CSRF Protection**: Semua form memiliki CSRF token
3. **SQL Injection Prevention**: Menggunakan Eloquent ORM
4. **Authorization Checks**: Setiap aksi di-check dengan role/ownership
5. **Input Validation**: Semua input di-validate
6. **Session Security**: Secure session management

## Performance Optimization

1. **Query Optimization**: Eager loading untuk relationships
2. **Caching**: Cache important queries
3. **Database Indexing**: Index pada foreign keys
4. **Asset Minification**: Minify CSS/JS untuk production

## Testing

### Unit Tests
```php
// Test model relationships
php artisan test --filter=HarvestTest
```

### Integration Tests
```php
// Test full workflow
php artisan test --filter=DistributionWorkflowTest
```

### Run All Tests
```php
php artisan test
```

---

**Technical Documentation v1.0.0**
**Last Updated: December 2024**
