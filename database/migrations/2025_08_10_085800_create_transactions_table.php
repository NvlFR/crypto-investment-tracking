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
        Schema::create('transactions', function (Blueprint $table) {
            // Kolom Utama
            $table->uuid('id')->primary();
            $table->foreignUuid('user_id')->constrained('users')->onDelete('cascade');
            $table->string('type'); // ENUM: BUY, SELL, SWAP, TOPUP, WITHDRAW, FEE

            // Aset yang ditukar/dilepas (sumber)
            $table->string('from_asset_symbol', 20)->nullable();
            $table->decimal('from_amount', 28, 18)->nullable();

            // Aset yang diterima (tujuan)
            $table->string('to_asset_symbol', 20)->nullable();
            $table->decimal('to_amount', 28, 18)->nullable();

            // Informasi Fee (Biaya Transaksi)
            $table->string('fee_asset_symbol', 20)->nullable();
            $table->decimal('fee_amount', 28, 18)->nullable();

            // Data Akuntansi & Analitis
            $table->decimal('spot_price_usd', 20, 10)->nullable()->comment('Harga aset per unit dalam USD saat transaksi');
            $table->decimal('cost_basis_rp', 28, 8)->nullable()->comment('Cost basis dari aset yang dilepas (untuk SELL/SWAP)');
            $table->decimal('realized_pl_rp', 28, 8)->nullable()->comment('Profit/Loss yang direalisasikan (untuk SELL/SWAP)');

            // Metadata & Timestamps
            $table->timestamp('transaction_timestamp');
            $table->jsonb('meta_data')->nullable()->comment('Simpan data asli dari API, exchange_tx_id, atau info unik lainnya');
            $table->timestamps(); // created_at dan updated_at
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('transactions');
    }
};  
