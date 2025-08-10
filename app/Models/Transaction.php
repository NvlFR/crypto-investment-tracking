<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Transaction extends Model
{
    use HasFactory, HasUuids;

    protected $fillable = [
        'user_id',
        'type',
        'from_asset_symbol',
        'from_amount',
        'to_asset_symbol',
        'to_amount',
        'fee_asset_symbol',
        'fee_amount',
        'spot_price_usd',
        'cost_basis_rp',
        'realized_pl_rp',
        'transaction_timestamp',
        'meta_data',
    ];

    protected function casts(): array
    {
        return [
            'from_amount' => 'decimal:18',
            'to_amount' => 'decimal:18',
            'fee_amount' => 'decimal:18',
            'spot_price_usd' => 'decimal:10',
            'cost_basis_rp' => 'decimal:8',
            'realized_pl_rp' => 'decimal:8',
            'transaction_timestamp' => 'datetime',
            'meta_data' => 'array',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function purchaseLot(): HasOne
    {
        return $this->hasOne(PurchaseLot::class);
    }
}
