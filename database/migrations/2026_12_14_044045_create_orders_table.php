
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('orders', function (Blueprint $table) {
            $table->id();

            $table->string('order_code')->unique();

            $table->foreignId('customer_id')
                  ->constrained('customers')
                  ->restrictOnDelete();

            $table->date('order_date');
            $table->date('estimated_finish')->nullable();

            $table->enum('status', [
                'diterima',
                'dicuci',
                'dikeringkan',
                'disetrika',
                'selesai',
                'diambil'
            ])->default('diterima');

            $table->decimal('total_price', 12, 2)
                  ->default(0);

            $table->text('notes')->nullable();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('orders');
    }
};
