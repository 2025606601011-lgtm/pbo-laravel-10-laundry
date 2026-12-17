
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('payments', function (Blueprint $table) {
            $table->id();

            $table->foreignId('order_id')
                  ->constrained('orders')
                  ->cascadeOnDelete();

            $table->string('payment_code')->unique();

            $table->date('payment_date')->nullable();

            $table->decimal('amount', 12, 2);

            $table->enum('method', [
                'tunai',
                'transfer',
                'qris'
            ]);

            $table->enum('status', [
                'belum_lunas',
                'lunas'
            ])->default('belum_lunas');

            $table->text('notes')->nullable();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('payments');
    }
};
