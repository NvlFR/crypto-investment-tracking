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
        Schema::create('purchase_lots', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->foreignUuid('user_id')->constrained('users')->onDelete('cascade');

            // Link ke transaksi BUY asli untuk audit
            $table->foreignUuid('transaction_id')->constrained('transactions')->onDelete('cascade');

            $table->string('asset_symbol', 20);

            // Jumlah total yang dibeli dalam lot ini
            $table->decimal('quantity', 28, 18);

            // Jumlah yang masih tersisa dari lot ini setelah penjualan
            $table->decimal('remaining_quantity', 28, 18)->comment('Kunci untuk FIFO, akan berkurang setiap ada penjualan');

            // Harga beli per unit dalam Rupiah untuk lot spesifik ini
            $table->decimal('cost_per_unit_rp', 28, 8);

            $table->timestamp('purchase_timestamp');
            $table->timestamps(); // created_at dan updated_at
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('purchase_lots');
    }
};
