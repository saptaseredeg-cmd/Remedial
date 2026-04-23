# TESTING GUIDE - Sistem Laundry RBAC

## Prerequisites
- Database sudah di-migrate
- Services sudah di-seed (6 default services)
- User dengan berbagai role sudah ada

## Test Scenarios

### 1. ADMIN TESTING

#### Test Setup
- Login sebagai user dengan role `admin`
- Buka dashboard: `http://localhost:8000/admin`

#### Test Cases

**A. User Management Access**
```
✅ Admin bisa akses /admin/users
✅ Admin bisa buat user baru (role: pelanggan/karyawan)
✅ Admin bisa edit user
✅ Admin bisa hapus user
❌ Admin DITOLAK jika coba CRUD owner (security check)
❌ Admin DITOLAK jika coba CRUD layanan
```

**B. Form Validation**
```
✅ Email harus unique
✅ Password minimum 8 karakter
✅ Password confirmation harus match
✅ Role hanya bisa pelanggan atau karyawan
```

#### Test Commands
```bash
# Buat admin user untuk testing
php artisan tinker
User::create(['name' => 'John Admin', 'email' => 'admin@test.com', 'password' => bcrypt('password'), 'role' => 'admin'])
```

---

### 2. PELANGGAN TESTING

#### Test Setup
- Login sebagai user dengan role `pelanggan`
- Buka dashboard: `http://localhost:8000/pelanggan`

#### Test Cases

**A. Transaction Management**
```
✅ Pelanggan bisa lihat dashboard dengan statistik
✅ Pelanggan bisa buat transaksi baru
✅ Pelanggan bisa lihat daftar transaksi sendiri
✅ Pelanggan bisa batalkan transaksi yang status=pending
❌ Pelanggan TIDAK bisa batalkan transaksi completed
❌ Pelanggan TIDAK bisa lihat transaksi orang lain
```

**B. Transaction Creation**
```
✅ Memilih layanan dari dropdown (dari database seeded)
✅ Input jumlah kg
✅ Total price = service price × quantity
✅ Status otomatis = pending
✅ Karyawan auto-assign (ambil yang pertama)
```

#### Test Data
```
Services available:
- Cuci Biasa (10k) × 5 kg = 50k
- Cuci Kering (25k) × 2 kg = 50k
- Cuci + Setrika (15k) × 3 kg = 45k
```

#### Test Commands
```bash
# Buat pelanggan user
php artisan tinker
User::create(['name' => 'Budi Customer', 'email' => 'customer@test.com', 'password' => bcrypt('password'), 'role' => 'pelanggan'])
```

---

### 3. KARYAWAN TESTING

#### Test Setup
- Login sebagai user dengan role `karyawan`
- Buka dashboard: `http://localhost:8000/karyawan`

#### Test Cases

**A. Customer Transactions**
```
✅ Karyawan bisa buat transaksi untuk pelanggan terdaftar
✅ Karyawan bisa lihat daftar transaksi pelanggan
✅ Karyawan bisa mark transaksi sebagai completed
✅ Karyawan bisa lihat revenue dari transaksi mereka
```

**B. Guest Transactions**
```
✅ Karyawan bisa buat transaksi untuk guest (customer_id = null)
✅ Karyawan bisa lihat daftar transaksi guest
✅ Guest transactions tidak perlu dipilih pelanggan
✅ Auto-assign current karyawan sebagai handler
```

**C. Security**
```
✅ Karyawan hanya bisa complete transaksi mereka sendiri
❌ Karyawan TIDAK bisa complete transaksi karyawan lain
```

#### Test Workflow
```
1. Buka /karyawan/customer-transactions/create
2. Pilih pelanggan (Budi Customer)
3. Pilih layanan (Cuci Biasa)
4. Input quantity (5 kg)
5. Total akan otomatis: 10,000 × 5 = 50,000
6. Status = pending
7. Transaksi terlihat di /karyawan/customer-transactions
8. Click "Selesaikan" untuk ubah status ke completed
```

#### Test Commands
```bash
# Buat karyawan user
php artisan tinker
User::create(['name' => 'Andi Karyawan', 'email' => 'karyawan@test.com', 'password' => bcrypt('password'), 'role' => 'karyawan'])
```

---

### 4. REPORT TESTING

#### Test Setup
- Login sebagai owner/admin/karyawan
- Buka: `http://localhost:8000/report`

#### Test Cases

**A. Dashboard Display**
```
✅ Total Revenue dihitung dari transaksi completed
✅ Total Transactions dihitung dari transaksi completed
✅ Today Revenue dihitung hanya hari ini
```

**B. Report Generation**
```
✅ Pilih start date & end date
✅ Display transaksi dalam range tersebut
✅ Hitung total revenue & transaction count
✅ Tampilkan detail setiap transaksi
```

**C. Data Accuracy**
```
Contoh:
- Buat transaksi 1: Rp 50,000 (pelanggan)
- Buat transaksi 2: Rp 40,000 (guest)
- Complete keduanya
- Generate report hari yang sama
- Total harus: Rp 90,000 × 2 transaksi ✅
```

#### Test Commands
```bash
# Generate test transactions
php artisan tinker
$karyawan = User::where('role', 'karyawan')->first();
$pelanggan = User::where('role', 'pelanggan')->first();
$service = Service::first();

Transaction::create([
    'service_id' => $service->id,
    'customer_id' => $pelanggan->id,
    'karyawan_id' => $karyawan->id,
    'quantity' => 5,
    'total_price' => 50000,
    'status' => 'completed',
    'customer_type' => 'registered'
]);
```

---

## Database Inspection

### Check Current Data
```bash
# Login ke Laravel Tinker
php artisan tinker

# Users
User::all()

# Services
Service::all()

# Transactions
Transaction::all()
```

### Test SQL Queries
```bash
php artisan tinker

# Lihat completed transaksi hari ini
Transaction::where('status', 'completed')
    ->whereDate('created_at', today())
    ->sum('total_price')

# Lihat transaksi pending
Transaction::where('status', 'pending')->get()

# Lihat transaksi pelanggan tertentu
$customer = User::find(1);
Transaction::where('customer_id', $customer->id)->get()
```

---

## Common Issues & Solutions

### Issue 1: "Tidak ada karyawan tersedia"
**Solution:** Pastikan ada user dengan role `karyawan` di database
```bash
php artisan tinker
User::where('role', 'karyawan')->first()
```

### Issue 2: Transaksi tidak muncul di report
**Solution:** Pastikan transaksi status = `completed`, bukan `pending`
```bash
php artisan tinker
Transaction::where('status', 'completed')->get()
```

### Issue 3: Admin bisa CRUD owner
**Solution:** Pastikan ValidasiRole middleware aktif di route
- Check `routes/web.php`
- Check `bootstrap/app.php` role middleware registration

### Issue 4: Service price tidak muncul di dropdown
**Solution:** Pastikan services sudah di-seed
```bash
php artisan db:seed --class=ServiceSeeder
```

---

## Performance Testing

### Data Volume Test
```bash
# Buat banyak transaksi
php artisan tinker
for ($i = 0; $i < 100; $i++) {
    Transaction::create([
        'service_id' => 1,
        'customer_id' => 1,
        'karyawan_id' => 1,
        'quantity' => rand(1, 10),
        'total_price' => rand(10000, 100000),
        'status' => 'completed',
        'customer_type' => 'registered'
    ]);
}

# Test report query dengan 100+ data
# /report harus tetap load dengan cepat
```

---

## Sign Off Checklist

- [ ] Admin bisa CRUD user (non-owner)
- [ ] Pelanggan bisa buat & manage transaksi
- [ ] Karyawan bisa handle customer & guest transactions
- [ ] Report menampilkan keuangan dengan benar
- [ ] Security: Admin tidak bisa CRUD owner
- [ ] Security: Pelanggan hanya lihat transaksi sendiri
- [ ] Security: Karyawan hanya complete transaksi mereka
- [ ] Database migrations semua success
- [ ] 6 services sudah ter-seed
- [ ] All routes accessible dengan benar

