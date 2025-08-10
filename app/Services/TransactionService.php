<?php

namespace App\Services;

use App\Models\Holding;
use App\Models\PurchaseLot;
use App\Models\Transaction;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use InvalidArgumentException;
use Exception;

class TransactionService
{
    /**
     * Menangani pembuatan transaksi berdasarkan data yang divalidasi.
     */
    public function handleTransaction(array $data): Transaction
    {
        $user = Auth::user();

        return DB::transaction(function () use ($data, $user) {
            $type = strtolower($data['type']);

            switch ($type) {
                case 'buy':
                    return $this->createBuyTransaction($data, $user);
                case 'sell':
                    return $this->createSellTransaction($data, $user); // <-- Diaktifkan
                // case 'swap':
                //     return $this->createSwapTransaction($data, $user);
                default:
                    throw new InvalidArgumentException("Tipe transaksi '{$type}' tidak didukung.");
            }
        });
    }

    /**
     * Logika untuk menangani transaksi tipe SELL (FIFO).
     */
    protected function createSellTransaction(array $data, User $user): Transaction
    {
        $assetToSell = $data['from_asset_symbol']; // e.g., 'BTC'
        $amountToSell = $data['from_amount'];     // e.g., 0.05
        $fiatReceived = $data['to_amount'];       // e.g., 25000000

        // 1. Ambil semua lot pembelian untuk aset ini, urutkan dari yang paling lama (FIFO)
        $purchaseLots = $user->purchaseLots()
            ->where('asset_symbol', $assetToSell)
            ->where('remaining_quantity', '>', 0)
            ->orderBy('purchase_timestamp', 'asc')
            ->get();

        // Pastikan pengguna punya cukup aset untuk dijual
        $totalHoldings = $purchaseLots->sum('remaining_quantity');
        if ($totalHoldings < $amountToSell) {
            throw new Exception('Jumlah aset yang dimiliki tidak mencukupi untuk dijual.');
        }

        // 2. Loop melalui lot untuk menghitung cost basis dan update lot
        $costBasisOfSoldAssets = 0;
        $amountLeftToSell = $amountToSell;

        foreach ($purchaseLots as $lot) {
            if ($amountLeftToSell <= 0) break;

            $amountToTakeFromLot = min($amountLeftToSell, $lot->remaining_quantity);

            // Akumulasi cost basis dari lot ini
            $costBasisOfSoldAssets += $amountToTakeFromLot * $lot->cost_per_unit_rp;

            // Kurangi sisa kuantitas di lot ini
            $lot->remaining_quantity -= $amountToTakeFromLot;
            $lot->save();

            $amountLeftToSell -= $amountToTakeFromLot;
        }

        // 3. Hitung Realized Profit/Loss
        $realizedPL = $fiatReceived - $costBasisOfSoldAssets;

        // 4. Buat record transaksi SELL
        $transaction = $user->transactions()->create([
            'type' => 'SELL',
            'from_asset_symbol' => $assetToSell,
            'from_amount' => $amountToSell,
            'to_asset_symbol' => $data['to_asset_symbol'], // e.g., 'IDR'
            'to_amount' => $fiatReceived,
            'cost_basis_rp' => $costBasisOfSoldAssets,
            'realized_pl_rp' => $realizedPL,
            'transaction_timestamp' => $data['transaction_timestamp'],
        ]);

        // 5. Update holdings untuk aset kripto (berkurang)
        $this->updateHolding($user, $assetToSell, -$amountToSell, -$costBasisOfSoldAssets);

        // 6. Update holdings untuk aset fiat (bertambah)
        $this->updateHolding($user, $data['to_asset_symbol'], $fiatReceived);

        return $transaction;
    }

    /**
     * Logika untuk menangani transaksi tipe BUY.
     * (Tidak ada perubahan di metode ini)
     */
    protected function createBuyTransaction(array $data, User $user): Transaction
    {
        // ... kode dari sebelumnya, tidak perlu diubah ...
    }

    /**
     * Helper method untuk mengupdate atau membuat holding.
     * (Tidak ada perubahan di metode ini)
     */
    protected function updateHolding(User $user, string $assetSymbol, float $quantityChange, float $costChange = 0): void
    {
        // ... kode dari sebelumnya, tidak perlu diubah ...
    }
}
