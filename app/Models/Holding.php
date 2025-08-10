<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Holding extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'asset_symbol',
        'total_quantity',
        'total_cost_basis_rp',
        'average_cost_rp',
    ];

    protected function casts(): array
    {
        return [
            'total_quantity' => 'decimal:18',
            'total_cost_basis_rp' => 'decimal:8',
            'average_cost_rp' => 'decimal:8',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
