
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('bookings', function (Blueprint $table) {
            $table->id();

            // Relasi dengan pelanggan
            $table->foreignId('user_id')
                ->constrained('users')
                ->restrictOnDelete();

            // Relasi dengan paket foto
            $table->foreignId('package_id')
                ->constrained('packages')
                ->restrictOnDelete();

            // Informasi reservasi
            $table->string('booking_code', 30)->unique();
            $table->date('booking_date');
            $table->time('start_time');
            $table->time('end_time');
            $table->unsignedInteger('number_of_people')->default(1);

            // Informasi harga dan status
            $table->decimal('total_price', 12, 2);
            $table->string('status')->default('pending');

            // Catatan pelanggan
            $table->text('notes')->nullable();

            $table->timestamps();

            // Index untuk pencarian jadwal
            $table->index(['booking_date', 'start_time']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('bookings');
    }
};
