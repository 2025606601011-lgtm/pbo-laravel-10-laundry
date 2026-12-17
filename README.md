nama: FREDA ADI WARDANA
NIM :2025606601011
KELAS :A




# LaundryPro — Sistem Informasi Laundry.

Aplikasi web **Sistem Informasi Laundry** berbasis **Laravel 12**, dibuat untuk Tugas Besar Praktikum **Pemrograman Berorientasi Objek (PBO)**. Aplikasi mencakup manajemen pelanggan, layanan cuci, transaksi/order, pembayaran (DP & pelunasan), status pengerjaan, laporan pendapatan, dan manajemen pengguna — dengan lapisan domain PBO custom yang dipakai nyata di logika bisnis.

## Fitur

- **Autentikasi & Role** — login/logout, role `admin` (akses penuh) dan `kasir` (operasional), middleware `EnsureUserHasRole`
- **Dashboard** — statistik pelanggan, layanan aktif, order, total lunas, order terbaru
- **Pelanggan** — CRUD + pencarian
- **Layanan** — CRUD (khusus admin), tipe `kiloan`/`satuan`, harga per `kg`/`pcs`, toggle aktif/nonaktif
- **Order/Transaksi** — form multi-item, kode otomatis `ORD-YYYYMMDD-XXXX`, snapshot harga saat transaksi, status cucian: `diterima → dicuci → dikeringkan → disetrika → selesai → diambil`
- **Pembayaran** — DP/sebagian/pelunasan, metode Tunai/Transfer/QRIS, kode `PAY-YYYYMMDD-XXXX`, validasi nominal tidak boleh melebihi sisa tagihan, status bayar dihitung otomatis (Belum Bayar / Belum Lunas / Lunas)
- **Struk/Nota** — halaman struk per pembayaran, siap cetak browser
- **Laporan** — filter tanggal, ringkasan pendapatan, grafik harian, detail pembayaran, tombol cetak (khusus admin)
- **Manajemen Pengguna** — tambah/edit/hapus akun, ganti role, reset password (khusus admin)

## Teknologi

- **Backend:** Laravel 12.x, PHP ^8.2 (platform lock `8.2.0` agar kompatibel XAMPP PHP 8.2+)
- **Database:** MySQL (XAMPP), Eloquent ORM, migration & seeder
- **Frontend:** Blade template, CSS custom `public/css/laundrypro.css`, font Plus Jakarta Sans
- **Arsitektur:** MVC + Service Layer + Domain Layer (PBO)

## Instalasi di XAMPP (Windows)

```powershell
# 1. Pastikan Apache & MySQL XAMPP aktif
# 2. Buat database
mysql -u root -e "CREATE DATABASE laundrypro CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;"

# 3. Masuk folder project
cd C:\xampp\htdocs\laundrypro   # sesuaikan lokasi folder Anda

# 4. Install dependency
composer install
npm install

# 5. Environment
copy .env.example .env
# Edit .env: DB_DATABASE=laundrypro, DB_USERNAME=root, DB_PASSWORD= (kosong)
php artisan key:generate

# 6. Migrasi + data awal (akun & master layanan)
php artisan migrate:fresh --seed

# 7. Build asset (CSS/JS)
npm run build

# 8. Jalankan
php artisan serve
```

Buka `http://127.0.0.1:8000`.

## Akun Demo

| Role | Email | Password |
|---|---|---|
| Admin | `admin@laundrypro.test` | `admin12345` |
| Kasir | `kasir@laundrypro.test` | `kasir12345` |

## Struktur Folder & Arsitektur

```
app/
├── Domain/                  # Class PBO custom (logika bisnis)
│   ├── Services/            # LaundryService (abstract), KiloanService, SatuanService, LaundryServiceFactory
│   └── Transactions/        # InvoiceNumberGenerator, BillSummary
├── Interfaces/              # PricingInterface, PayableInterface, ReportableInterface
├── Traits/                  # FormatsRupiah, LogsActivity
├── Exceptions/              # LaundryException + 5 custom exception
├── Services/                # TransactionService, PaymentService, ReportService
├── Http/
│   ├── Controllers/         # Controller tipis — delegasi ke Service/Domain
│   ├── Middleware/          # EnsureUserHasRole
│   └── Requests/
├── Models/                  # User, Customer, Service, Order, OrderDetail, Payment
└── Policies/
resources/views/             # layouts, auth, dashboard, customers, services, orders, payments, reports, users
database/                    # migrations + seeders
tests/                       # Feature & Unit test
public/css/laundrypro.css    # styling custom
docs/screenshots/            # dokumentasi screenshot
```

**Alur:** `Route → Middleware(role) → Controller (validasi FormRequest/manual) → Service (DB transaction) → Domain (PBO) → Model/Eloquent → View`

## Database & Relasi Eloquent

| Tabel | Isi | Relasi |
|---|---|---|
| `users` | name, email, password, role | `hasMany` orders, payments |
| `customers` | name, phone (unik), address | `hasMany` orders |
| `services` | name, type (kiloan/satuan), unit, price, is_active | `hasMany` order_details |
| `orders` | order_code (unik), customer_id, order_date, estimated_finish, status, total_price, notes | `belongsTo` customer; `hasMany` order_details, payments |
| `order_details` | order_id, service_id, quantity, unit_price (snapshot), subtotal | `belongsTo` order & service |
| `payments` | order_id, payment_code (unik), payment_date, amount, method, status | `belongsTo` order |
| `status_histories` | order_id, changed_by, from_status, to_status | `belongsTo` order & user |

Catatan: `unit_price` disimpan sebagai **snapshot** di `order_details` sehingga perubahan tarif layanan tidak mengubah histori transaksi.

## Pemetaan 14 Materi PBO ke Source Code

| # | Materi | Implementasi | Lokasi File |
|---|---|---|---|
| 1 | Pengenalan PBO & Laravel | Project Laravel 12 jalan, `.env`+MySQL, git | seluruh project |
| 2 | Class & Object (≥5 class custom) | `KiloanService`, `SatuanService`, `LaundryServiceFactory`, `BillSummary`, `InvoiceNumberGenerator`, `ReportService` | `app/Domain/**`, `app/Services/**` |
| 3 | Property & Method | `calculate()`, `describe()`, `remainingAmount()`, `isPaidOff()`, `summary()` | `app/Domain/Services/*`, `app/Domain/Transactions/BillSummary.php` |
| 4 | Constructor & Destructor | Constructor wajib: `BillSummary`, `ReportService`, `LaundryService`; Destructor `__destruct()` di trait `LogsActivity` | `app/Domain/Transactions/BillSummary.php`, `app/Services/ReportService.php`, `app/Domain/Services/LaundryService.php`, `app/Traits/LogsActivity.php` |
| 5 | Encapsulation | Properti `private`/`protected` + getter tervalidasi | `app/Domain/Services/LaundryService.php`, `app/Domain/Transactions/BillSummary.php` |
| 6 | Inheritance | `LaundryService` → `KiloanService`, `SatuanService`; `PaymentMethod` → `CashPayment`, `TransferPayment`, `QrisPayment` | `app/Domain/Services/`, `app/Domain/Payments/` |
| 7 | Polymorphism | `calculate()` & `describe()` perilaku beda per jenis layanan | `KiloanService.php` vs `SatuanService.php` via `PricingInterface` |
| 8 | Abstraction | `abstract class LaundryService`, `abstract class LaundryException` | `app/Domain/Services/LaundryService.php`, `app/Exceptions/LaundryException.php` |
| 9 | Interface | `PricingInterface`, `PayableInterface`, `ReportableInterface` | `app/Interfaces/` |
| 10 | Static, Final, Trait | `InvoiceNumberGenerator::next()` static; `final` pada service domain; trait `FormatsRupiah`, `LogsActivity` | `app/Domain/Transactions/InvoiceNumberGenerator.php`, `app/Traits/` |
| 11 | Exception Handling | `LaundryException` (abstract) + `InvalidQuantityException`, `OverpaymentException`, `ServiceInactiveException`, `InvalidStatusTransitionException` — ditangkap di Controller → pesan validasi | `app/Exceptions/`, `OrderController`, `PaymentController` |
| 12 | Relasi Objek & Database | 7 tabel, relasi Eloquent (customer↔orders↔details↔payments) | `app/Models/`, `database/migrations/` |
| 13 | MVC & Service Layer | Controller tipis → `TransactionService`, `PaymentService`, `ReportService` → Domain → Model | `app/Http/Controllers/`, `app/Services/` |
| 14 | Testing & Publikasi | Feature test (auth, role, CRUD, order, payment) + Unit test PBO; commit bertahap; README ini | `tests/`, git history |

### Catatan transparan terhadap rubrik
- **Destructor:** `__destruct()` ada di trait `LogsActivity` (`app/Traits/LogsActivity.php`) — dipanggil PHP saat objek service dilepas; mencatat penutupan aktivitas ke log.
- **`status_histories`:** sudah ada tabel `status_histories` — setiap perubahan status order dicatat (from/to/changed_by) di `OrderController::updateStatus`.
- **`PaymentMethod`:** `abstract PaymentMethod` + `CashPayment`, `TransferPayment`, `QrisPayment` + `PaymentMethodFactory` di `app/Domain/Payments/` — dipakai `PaymentService::recordPayment()` untuk validasi & resolusi metode.

## Pengujian

```powershell
php artisan test          # Feature + Unit test
php artisan migrate:fresh --seed
php artisan serve
```

**Hasil saat ini:** `Tests: 25 passed (182 assertions)` — auth, role, CRUD pelanggan/layanan, order+payment flow, unit test PBO (kiloan/satuan/factory/BillSummary).

### Checklist uji manual
- [ ] Login admin & kasir; akses halaman sesuai role
- [ ] CRUD pelanggan, layanan, order multi-item, pembayaran DP & pelunasan
- [ ] Nominal bayar > sisa tagihan → ditolak
- [ ] Status cucian bisa diubah; struk pembayaran bisa dicetak
- [ ] Laporan filter tanggal + grafik + cetak
- [ ] Manajemen pengguna (tambah/edit/hapus, ganti role)

## Git & GitHub

Repository target: `pbo-laravel-10-laundry`.

```powershell
git init
git add -A
git commit -m "feat: ..."
git remote add origin https://github.com/<username>/pbo-laravel-10-laundry.git
git push -u origin main
```

Riwayat commit dibuat bertahap sesuai progres nyata (lihat `git log`).

## Dokumentasi Screenshot & Video

- Screenshot halaman utama disimpan di `docs/screenshots/` — **belum diisi**, silakan capture manual: login, dashboard, pelanggan, layanan, order, pembayaran, struk, laporan, pengguna.
- Naskah video demo (15–20 menit): login → dashboard → CRUD → buat order → pembayaran → struk → laporan → bedah kode PBO per materi → `php artisan test`.

## Lisensi & Catatan

Proyek tugas kuliah — bebas dimodifikasi untuk keperluan demonstrasi dan live challenge.
