<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Order extends Model
{
    public const STATUS_DITERIMA = 'diterima';
    public const STATUS_DICUCI = 'dicuci';
    public const STATUS_DIKERINGKAN = 'dikeringkan';
    public const STATUS_DISETRIKA = 'disetrika';
    public const STATUS_SELESAI = 'selesai';
    public const STATUS_DIAMBIL = 'diambil';

    /**
     * Atribut yang dapat diisi secara massal.
     *
     * @var list<string>
     */
    protected $fillable = [
        'order_code',
        'customer_id',
        'order_date',
        'estimated_finish',
        'status',
        'total_price',
        'notes',
    ];

    /**
     * Konversi tipe atribut model.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'order_date' => 'date',
            'estimated_finish' => 'date',
            'total_price' => 'decimal:2',
        ];
    }

    /**
     * Pelanggan pemilik order ini.
     */
    public function customer(): BelongsTo
    {
        return $this->belongsTo(Customer::class);
    }

    /**
     * Rincian item layanan dalam order ini.
     */
    public function orderDetails(): HasMany
    {
        return $this->hasMany(OrderDetail::class);
    }

    /**
     * Riwayat pembayaran untuk order ini.
     */
    public function payments(): HasMany
    {
        return $this->hasMany(Payment::class);
    }

    /**
     * Pembayaran terbaru untuk order ini.
     */
    /**
     * Riwayat perubahan status cucian order ini.
     */
    public function statusHistories(): HasMany
    {
        return $this->hasMany(StatusHistory::class);
    }

    public function latestPayment(): HasOne
    {
        return $this->hasOne(Payment::class)->latestOfMany();
    }

    /**
     * Daftar status cucian yang valid beserta label tampilannya.
     *
     * @return array<string, string>
     */
    public static function statuses(): array
    {
        return [
            self::STATUS_DITERIMA => 'Diterima',
            self::STATUS_DICUCI => 'Dicuci',
            self::STATUS_DIKERINGKAN => 'Dikeringkan',
            self::STATUS_DISETRIKA => 'Disetrika',
            self::STATUS_SELESAI => 'Selesai',
            self::STATUS_DIAMBIL => 'Diambil',
        ];
    }

    /**
     * Label status order yang ramah tampilan.
     */
    public function statusLabel(): string
    {
        return self::statuses()[$this->status] ?? ucfirst((string) $this->status);
    }

    /**
     * Kelas badge CSS berdasarkan status order.
     */
    public function statusBadgeClass(): string
    {
        return match ($this->status) {
            self::STATUS_DITERIMA => 'badge-neutral',
            self::STATUS_DICUCI, self::STATUS_DIKERINGKAN, self::STATUS_DISETRIKA => 'badge-warning',
            self::STATUS_SELESAI => 'badge-admin',
            self::STATUS_DIAMBIL => 'badge-kasir',
            default => 'badge-neutral',
        };
    }

    /**
     * Menghasilkan kode order unik berformat ORD-YYYYMMDD-XXXX.
     */
    public static function generateOrderCode(): string
    {
        $prefix = 'ORD-' . now()->format('Ymd') . '-';
        $latestCode = self::where('order_code', 'like', $prefix . '%')
            ->orderByDesc('order_code')
            ->value('order_code');

        $sequence = $latestCode
            ? ((int) substr($latestCode, strlen($prefix))) + 1
            : 1;

        do {
            $candidate = $prefix . str_pad((string) $sequence, 4, '0', STR_PAD_LEFT);
            $sequence++;
        } while (self::where('order_code', $candidate)->exists());

        return $candidate;
    }

    /**
     * Total nominal pembayaran yang sudah masuk untuk order ini.
     */
    public function totalPaid(): float
    {
        if ($this->relationLoaded('payments')) {
            return (float) $this->payments->sum('amount');
        }

        if (isset($this->paid_amount)) {
            return (float) $this->paid_amount;
        }

        return (float) $this->payments()->sum('amount');
    }

    /**
     * Sisa tagihan yang belum dibayar pada order ini.
     */
    public function remainingAmount(): float
    {
        return round(max(0, (float) $this->total_price - $this->totalPaid()), 2);
    }

    /**
     * Memeriksa apakah pembayaran order sudah lunas.
     */
    public function isPaidOff(): bool
    {
        $totalPrice = round((float) $this->total_price, 2);
        $totalPaid = round($this->totalPaid(), 2);

        return $totalPrice <= 0 || $totalPaid >= $totalPrice;
    }

    /**
     * Status pembayaran order sesuai aturan akumulasi pembayaran.
     */
    public function paymentStatusLabel(): string
    {
        $totalPaid = round($this->totalPaid(), 2);
        $totalPrice = round((float) $this->total_price, 2);

        if ($totalPrice <= 0 || $totalPaid >= $totalPrice) {
            return 'Lunas';
        }

        if ($totalPaid <= 0) {
            return 'Belum Bayar';
        }

        return 'Belum Lunas';
    }

    /**
     * Kelas badge CSS untuk status pembayaran order.
     */
    public function paymentBadgeClass(): string
    {
        return match ($this->paymentStatusLabel()) {
            'Lunas' => 'badge-kasir',
            'Belum Lunas' => 'badge-warning',
            default => 'badge-danger',
        };
    }
}
