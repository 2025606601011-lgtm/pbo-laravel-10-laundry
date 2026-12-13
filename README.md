# LaundryPro — Sistem Informasi Laundry

Aplikasi web Sistem Informasi Laundry berbasis **Laravel 12**, dibuat untuk Tugas Besar Praktikum Pemrograman Berorientasi Objek (PBO).

## Teknologi
- Laravel 12.x (kompatibel PHP 8.2+ via `config.platform.php`)
- PHP 8.4 (lokal) / target XAMPP PHP 8.2+
- MySQL (XAMPP)
- Blade + Tailwind CSS (Vite)

## Status
Tahap 1 — Setup awal. Belum ada fitur bisnis.

## Instalasi (XAMPP)
```powershell
cd C:\xampp\htdocs\laundrypro
composer install
copy .env.example .env   # atur DB_DATABASE=laundrypro
php artisan key:generate
php artisan migrate --seed
npm install && npm run build
php artisan serve
```

## Database
- Nama: `laundrypro`
- User: `root`, password kosong (default XAMPP)

## Struktur yang direncanakan
- `app/Domain/` — class PBO custom (Services, Payments, Transactions, Reports)
- `app/Interfaces/` — PricingInterface, PayableInterface, ReportableInterface
- `app/Traits/` — FormatsRupiah, LogsActivity
- `app/Exceptions/` — custom exception laundry
- `app/Services/` — TransactionService, PaymentService, dll
- `app/Models/` — User, Customer, Service, Transaction, TransactionItem, Payment, StatusHistory

Detail akan dilengkapi pada tahap berikutnya.
