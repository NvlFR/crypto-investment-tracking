<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('user_settings', function (Blueprint $table) {
            $table->id();

            // Setiap setelan harus dimiliki oleh satu pengguna unik
            $table->foreignUuid('user_id')->unique()->constrained('users')->onDelete('cascade');

            // Pilihan metode kalkulasi default pengguna
            $table->string('calculation_method')->default('AVERAGE')->comment('Contoh: AVERAGE, FIFO');

            // Mata uang utama yang akan ditampilkan di seluruh aplikasi
            $table->string('display_currency')->default('IDR');

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('user_settings');
    }
};
