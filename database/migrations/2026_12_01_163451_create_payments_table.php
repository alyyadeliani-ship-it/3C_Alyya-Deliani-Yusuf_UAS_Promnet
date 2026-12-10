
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

            // Relasi dengan reservasi
            $table->foreignId('booking_id')
                ->constrained('bookings')
                ->cascadeOnDelete();

            // Metode pembayaran
            $table->enum('payment_method', [
            'bank_transfer',
            'pay_at_studio'
            ]);

            // Jumlah pembayaran
            $table->decimal('amount', 12, 2);

            // Status pembayaran
            $table->enum('status', [
                'pending',
                'paid',
                'failed',
                'refunded'
            ])->default('pending');

            // Bukti transfer manual
            $table->string('proof_image')->nullable();

            // Data transaksi payment gateway
            $table->string('transaction_id')->nullable();
            $table->string('payment_gateway')->nullable();

            // Waktu pembayaran
            $table->timestamp('paid_at')->nullable();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('payments');
    }
};
