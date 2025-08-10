<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PurchaseLot extends Model
{
    use HasFactory, HasUuids;

    protected $fillable = [
        'user_id',
        'transaction_id',
        'asset_symbol',
        'quantity',
        'remaining_quantity',
        'cost_per_unit_rp',
        'purchase_timestamp',
    ];

    protected function casts(): array
    {
        return [
            'quantity' => 'decimal:18',
            'remaining_quantity' => 'decimal:18',
            'cost_per_unit_rp' => 'decimal:8',
            'purchase_timestamp' => 'datetime',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function transaction(): BelongsTo
    {
        return $this->belongsTo(Transaction::class);
    }
}
