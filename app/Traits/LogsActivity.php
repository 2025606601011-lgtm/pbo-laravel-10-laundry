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
}
