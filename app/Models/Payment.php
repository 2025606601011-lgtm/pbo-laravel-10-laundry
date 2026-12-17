<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Payment extends Model
{
    public const METHOD_TUNAI = 'tunai';
    public const METHOD_TRANSFER = 'transfer';
    public const METHOD_QRIS = 'qris';

    public const STATUS_BELUM_LUNAS = 'belum_lunas';
    public const STATUS_LUNAS = 'lunas';

    /**
     * Atribut yang dapat diisi secara massal.
     *
     * @var list<string>
     */
    protected $fillable = [
        'order_id',
        'payment_code',
        'payment_date',
        'amount',
        'method',
        'status',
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
            'payment_date' => 'date',
            'amount' => 'decimal:2',
        ];
    }

    /**
     * Order yang dibayar oleh transaksi pembayaran ini.
     */
    public function order(): BelongsTo
    {
        return $this->belongsTo(Order::class);
    }

    /**
     * Daftar metode pembayaran yang didukung.
     *
     * @return array<string, string>
     */
    public static function methods(): array
    {
        return [
            self::METHOD_TUNAI => 'Tunai',
            self::METHOD_TRANSFER => 'Transfer',
            self::METHOD_QRIS => 'QRIS',
        ];
    }

    /**
     * Daftar status baris pembayaran.
     *
     * @return array<string, string>
     */
    public static function statuses(): array
    {
        return [
            self::STATUS_BELUM_LUNAS => 'Belum Lunas',
            self::STATUS_LUNAS => 'Lunas',
        ];
    }

    /**
     * Label metode pembayaran yang ramah tampilan.
     */
    public function methodLabel(): string
    {
        return self::methods()[$this->method] ?? strtoupper((string) $this->method);
    }

    /**
     * Kelas badge CSS berdasarkan metode pembayaran.
     */
    public function methodBadgeClass(): string
    {
        return match ($this->method) {
            self::METHOD_TUNAI => 'badge-kasir',
            self::METHOD_TRANSFER => 'badge-admin',
            self::METHOD_QRIS => 'badge-warning',
            default => 'badge-neutral',
        };
    }

    /**
     * Label status baris pembayaran.
     */
    public function statusLabel(): string
    {
        return self::statuses()[$this->status] ?? ucfirst((string) $this->status);
    }

    /**
     * Menghasilkan kode pembayaran unik berformat PAY-YYYYMMDD-XXXX.
     */
    public static function generatePaymentCode(): string
    {
        $prefix = 'PAY-' . now()->format('Ymd') . '-';
        $latestCode = self::where('payment_code', 'like', $prefix . '%')
            ->orderByDesc('payment_code')
            ->value('payment_code');

        $sequence = $latestCode
            ? ((int) substr($latestCode, strlen($prefix))) + 1
            : 1;

        do {
            $candidate = $prefix . str_pad((string) $sequence, 4, '0', STR_PAD_LEFT);
            $sequence++;
        } while (self::where('payment_code', $candidate)->exists());

        return $candidate;
    }
}
