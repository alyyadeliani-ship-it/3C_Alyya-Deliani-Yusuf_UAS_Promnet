
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('studio_schedules', function (Blueprint $table) {
            $table->id();

            // Hari operasional (0 = Minggu, 6 = Sabtu)
            $table->unsignedTinyInteger('day_of_week')->unique();

            // Jam operasional
            $table->time('open_time')->nullable();
            $table->time('close_time')->nullable();

            // Status studio
            $table->boolean('is_open')->default(true);

            // Keterangan tambahan
            $table->text('notes')->nullable();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('studio_schedules');
    }
};
