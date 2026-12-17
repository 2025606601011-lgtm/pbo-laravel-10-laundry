<?php

namespace App\Traits;

use Illuminate\Support\Facades\Log;

// Trait: pencatatan aktivitas bisnis ke log Laravel.
trait LogsActivity
{
    public function logActivity(string $message, array $context = []): void
    {
        Log::info("[LaundryPro] {$message}", $context);
    }

    /**
     * Destructor: dipanggil PHP saat objek yang memakai trait ini dilepas
     * (di Laravel umumnya saat akhir request). Mencatat penutup aktivitas.
     */
    public function __destruct()
    {
        Log::info('[LaundryPro] Objek service dilepas.', ['class' => static::class]);
    }
}
