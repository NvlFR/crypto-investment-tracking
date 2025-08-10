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
        Schema::create('holdings', function (Blueprint $table) {
            $table->id();
            $table->foreignUuid('user_id')->constrained('users')->onDelete('cascade');

            // Simbol aset, e.g., 'BTC', 'ETH', atau 'IDR' untuk fiat wallet
            $table->string('asset_symbol', 20);

            // Total jumlah aset yang dimiliki saat ini
            $table->decimal('total_quantity', 28, 18);

            // Total modal dalam Rupiah yang digunakan untuk memperoleh aset ini
            $table->decimal('total_cost_basis_rp', 28, 8);

            // Harga rata-rata yang sudah dihitung (total_cost_basis_rp / total_quantity)
            $table->decimal('average_cost_rp', 28, 8)->comment('Dihitung untuk efisiensi');

            $table->timestamps(); // created_at dan updated_at

            // Setiap user hanya boleh punya satu baris per aset
            $table->unique(['user_id', 'asset_symbol']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('holdings');
    }
};
