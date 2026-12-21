<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('person_in_charges', function (Blueprint $table) {
            $table->id();

            $table->string('employee_code')->unique();
            $table->string('name');
            $table->string('position');
            $table->string('department')->nullable();
            $table->string('phone');
            $table->string('email')->nullable()->unique();
            $table->string('address')->nullable();
            $table->enum('status', ['Aktif', 'Tidak Aktif'])->default('Aktif');
            $table->text('notes')->nullable();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('person_in_charges');
    }
};
