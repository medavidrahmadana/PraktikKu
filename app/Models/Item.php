<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;

#[Fillable(['name', 'sku', 'category', 'unit', 'conversion_quantity', 'purchase_price', 'selling_price', 'stock', 'minimum_stock', 'expiry_date', 'notes'])]
class Item extends Model
{
    public const UNIT_CONVERSIONS = [
        'pcs' => 1,
        'lembar' => 10,
        'botol' => 1,
        'kotak' => 1,
    ];

    protected $appends = ['stock_display'];

    protected static function booted(): void
    {
        static::saving(function (Item $item): void {
            $item->conversion_quantity = self::UNIT_CONVERSIONS[$item->unit] ?? 1;
        });
    }

    public function getStockDisplayAttribute(): string
    {
        $conversion = self::UNIT_CONVERSIONS[$this->unit] ?? 1;
        $stock = (int) $this->stock;
        $whole = intdiv($stock, $conversion);
        $remainder = $stock % $conversion;

        if ($conversion === 1) {
            return "{$stock} {$this->unit} ({$stock} pcs)";
        }

        if ($whole === 0) {
            return "{$remainder} pcs ({$stock} pcs)";
        }

        return $remainder > 0
            ? "{$whole} {$this->unit} {$remainder} pcs ({$stock} pcs)"
            : "{$whole} {$this->unit} ({$stock} pcs)";
    }

    protected function casts(): array
    {
        return [
            'purchase_price' => 'decimal:2',
            'selling_price' => 'decimal:2',
            'expiry_date' => 'date',
            'conversion_quantity' => 'integer',
        ];
    }
}
