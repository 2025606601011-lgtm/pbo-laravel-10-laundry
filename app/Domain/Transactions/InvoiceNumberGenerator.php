<?php

namespace App\Domain\Transactions;

// Static method: generator nomor invoice LP-YYYYMMDD-0001 urut per hari.
class InvoiceNumberGenerator
{
    public static function next(string $prefix = 'LP'): string
    {
        $date = now()->format('Ymd');
        $base = "{$prefix}-{$date}-";

        // Kunci: cari nomor terbesar hari ini di semua tabel transaksi (orders.order_code)
        $latest = \App\Models\Order::where('order_code', 'like', $base . '%')
            ->orderByDesc('order_code')
            ->value('order_code');

        $seq = $latest ? ((int) substr($latest, strlen($base))) + 1 : 1;

        do {
            $candidate = $base . str_pad((string) $seq, 4, '0', STR_PAD_LEFT);
            $seq++;
        } while (\App\Models\Order::where('order_code', $candidate)->exists());

        return $candidate;
    }
}
