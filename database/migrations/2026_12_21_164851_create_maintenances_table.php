<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('maintenances', function (Blueprint $table) {
            $table->id();

            // Identitas perawatan
            $table->string('maintenance_code')->unique();

            // Kendaraan yang dirawat
            $table->foreignId('vehicle_id')
                ->nullable()
                ->constrained('vehicles')
                ->nullOnDelete();

            // Informasi perawatan
            $table->string('maintenance_type');
            $table->text('description')->nullable();

            // Jadwal dan pelaksanaan
            $table->date('scheduled_date');
            $table->date('completed_date')->nullable();

            // Informasi teknis dan biaya
            $table->unsignedInteger('odometer')->nullable();
            $table->string('workshop')->nullable();
            $table->decimal('cost', 15, 2)->default(0);

            // Status perawatan
            $table->string('status')->default('Dijadwalkan');

            // Catatan tambahan
            $table->text('notes')->nullable();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('maintenances');
    }
};
