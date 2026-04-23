# Dokumentasi Sistem Role-Based Access Control Laundry

## Overview
Sistem manajemen laundry dengan role-based access control yang memungkinkan:
- **Admin** dapat CRUD data user (pelanggan & karyawan), tetapi TIDAK bisa akses owner & crud layanan
- **Pelanggan** dapat melakukan transaksi layanan laundry
- **Karyawan** dapat melakukan transaksi untuk pelanggan terdaftar dan guest
- **Owner** dapat melihat laporan keuangan
- **Laporan Keuangan** dapat diakses oleh owner, admin, dan karyawan

## Database Models & Migrations

### 1. User Model (Already Exists)
- Attributes: id, name, email, password, role (owner|admin|karyawan|pelanggan)

### 2. Service Model (NEW)
**File:** `app/Models/Service.php`
- Attributes: id, name, price, description

**Migration:** `2025_04_21_000003_create_services_table.php`

### 3. Transaction Model (NEW)
**File:** `app/Models/Transaction.php`
- Attributes: id, service_id, customer_id, karyawan_id, quantity, total_price, status, customer_type
- Relationships: belongsTo Service, User (customer), User (karyawan)
- Status: pending, completed, cancelled
- Customer Type: registered, guest

**Migration:** `2025_04_21_000004_create_transactions_table.php`

### 4. Report Model (NEW)
**File:** `app/Models/Report.php`
- Attributes: id, date, total_revenue, transaction_count

**Migration:** `2025_04_21_000005_create_reports_table.php`

## Controllers

### AdminController
**File:** `app/Http/Controllers/Admin/AdminController.php`

Methods:
- `index()` - Dashboard dengan statistik user
- `users()` - List semua user (non-owner)
- `createUser()` - Form create user
- `storeUser()` - Simpan user baru
- `editUser()` - Form edit user
- `updateUser()` - Update user
- `deleteUser()` - Hapus user

**Validasi:** Admin TIDAK bisa CRUD owner dan layanan

### PelangganController
**File:** `app/Http/Controllers/Pelanggan/PelangganController.php`

Methods:
- `index()` - Dashboard dengan statistik transaksi
- `transactions()` - List transaksi pelanggan
- `createTransaction()` - Form buat transaksi
- `storeTransaction()` - Simpan transaksi
- `cancelTransaction()` - Batalkan transaksi pending

### KaryawanController
**File:** `app/Http/Controllers/Karyawan/KaryawanController.php`

Methods:
- `index()` - Dashboard dengan statistik
- `customerTransactions()` - List transaksi pelanggan
- `createCustomerTransaction()` - Form transaksi pelanggan
- `storeCustomerTransaction()` - Simpan transaksi pelanggan
- `guestTransactions()` - List transaksi guest
- `createGuestTransaction()` - Form transaksi guest
- `storeGuestTransaction()` - Simpan transaksi guest
- `completeTransaction()` - Tandai transaksi selesai

### ReportController
**File:** `app/Http/Controllers/Report/ReportController.php`

Methods:
- `index()` - Dashboard laporan dengan filter custom
- `generate()` - Generate laporan by date range
- `export()` - Export ke Excel (optional)

## Routes

### Admin Routes
```
GET    /admin                          - Admin dashboard
GET    /admin/users                    - List users
GET    /admin/users/create             - Form create user
POST   /admin/users                    - Store user
GET    /admin/users/{user}/edit        - Form edit user
PUT    /admin/users/{user}             - Update user
DELETE /admin/users/{user}             - Delete user
```

### Pelanggan Routes
```
GET    /pelanggan                      - Pelanggan dashboard
GET    /pelanggan/transactions         - List transaksi
GET    /pelanggan/transactions/create  - Form transaksi
POST   /pelanggan/transactions         - Store transaksi
PATCH  /pelanggan/transactions/{id}    - Cancel transaksi
```

### Karyawan Routes
```
GET    /karyawan                       - Karyawan dashboard
GET    /karyawan/customer-transactions - List transaksi pelanggan
GET    /karyawan/customer-transactions/create - Form transaksi pelanggan
POST   /karyawan/customer-transactions - Store transaksi pelanggan
GET    /karyawan/guest-transactions    - List transaksi guest
GET    /karyawan/guest-transactions/create - Form transaksi guest
POST   /karyawan/guest-transactions    - Store transaksi guest
PATCH  /karyawan/transactions/{id}/complete - Complete transaksi
```

### Report Routes
```
GET    /report                         - Laporan dashboard
POST   /report/generate                - Generate laporan by date
POST   /report/export                  - Export laporan
```

## Views Structure

```
resources/views/
├── admin/
│   ├── dashboard.blade.php
│   └── users/
│       ├── index.blade.php
│       ├── create.blade.php
│       └── edit.blade.php
├── pelanggan/
│   ├── dashboard.blade.php
│   └── transactions/
│       ├── index.blade.php
│       └── create.blade.php
├── karyawan/
│   ├── dashboard.blade.php
│   └── transactions/
│       ├── customer-index.blade.php
│       ├── customer-create.blade.php
│       ├── guest-index.blade.php
│       └── guest-create.blade.php
└── report/
    ├── index.blade.php
    └── generate.blade.php
```

## Seeded Data

### Services (6 layanan default)
1. Cuci Biasa - Rp 10.000
2. Cuci Kering (Dry Cleaning) - Rp 25.000
3. Cuci + Setrika - Rp 15.000
4. Cuci Sepatu - Rp 20.000
5. Cuci Bedcover & Selimut - Rp 30.000
6. Cuci Express (Same Day) - Rp 20.000

## Access Control Rules

### Admin
✅ CRUD user (pelanggan, karyawan)
❌ Tidak bisa CRUD owner
❌ Tidak bisa CRUD layanan
✅ Lihat laporan keuangan

### Pelanggan
✅ Lihat & kelola transaksi sendiri
✅ Buat transaksi
✅ Batalkan transaksi pending
❌ Tidak bisa akses transaksi orang lain

### Karyawan
✅ Buat transaksi untuk pelanggan terdaftar
✅ Buat transaksi untuk guest
✅ Selesaikan transaksi
✅ Lihat all transaksi yang dibuat
✅ Lihat laporan keuangan

### Owner
✅ Lihat laporan keuangan
✅ Full access (protected by role middleware)

## Cara Menggunakan

### 1. Login dengan Role yang Sesuai
- Admin, Pelanggan, atau Karyawan

### 2. Admin Management User
- Buka `/admin` → `Kelola User`
- Create: Input nama, email, password, pilih role (pelanggan/karyawan)
- Edit: Ubah data user
- Delete: Hapus user (confirm terlebih dahulu)

### 3. Pelanggan Create Transaction
- Buka `/pelanggan/transactions/create`
- Pilih layanan dan jumlah (kg)
- System otomatis assign karyawan pertama sebagai handler

### 4. Karyawan Manage Transactions
- Dashboard `/karyawan` menampilkan overview
- Kelola transaksi pelanggan terdaftar di `/karyawan/customer-transactions`
- Kelola transaksi guest di `/karyawan/guest-transactions`
- Click "Selesaikan" untuk mark transaksi completed

### 5. Generate Report
- Buka `/report`
- Isi date range start dan end
- Click "Generate" untuk lihat detail transaksi
- Tampilkan total revenue dan transaction count

## Security Features

1. **Role Middleware** - Mengecek user role sebelum akses route
2. **Authorization** - Admin tidak bisa CRUD owner/layanan
3. **Ownership Check** - Pelanggan hanya bisa batalkan transaksi sendiri
4. **Date Filtering** - Report memfilter transaksi completed saja
5. **CSRF Protection** - Semua form menggunakan @csrf token

## Future Enhancements

1. Service Management (Admin CRUD layanan) - bisa ditambahkan nanti
2. Excel Export untuk report
3. Payment status tracking
4. Customer rating system
5. Email notifications
6. SMS alerts untuk transaksi
7. Dashboard analytics dengan charts
