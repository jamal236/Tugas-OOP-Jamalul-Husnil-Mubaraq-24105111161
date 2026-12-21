<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('vehicles', function (Blueprint $table) {
            $table->id();

            // Identitas kendaraan
            $table->string('vehicle_code')->unique();
            $table->string('brand');
            $table->string('model');
            $table->year('year');
            $table->string('license_plate')->unique();

            // Spesifikasi kendaraan
            $table->enum('vehicle_type', ['Mobil', 'Motor']);
            $table->string('color')->nullable();
            $table->string('fuel_type')->nullable();
            $table->unsignedInteger('odometer')->default(0);

            // Status operasional
            $table->enum('status', [
                'Tersedia',
                'Digunakan',
                'Perawatan'
            ])->default('Tersedia');

            $table->text('description')->nullable();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('vehicles');
    }
};