<?php

namespace App\\Models;

use Illuminate\\Database\\Eloquent\\Model;

class Product extends Model
{
    protected $fillable = ['sku','name','product_type','category','operator','description','cost_price','selling_price','stock','min_stock','tracks_stock','is_active'];
    protected function casts(): array
    {
        return ['cost_price' => 'decimal:2', 'selling_price' => 'decimal:2', 'tracks_stock' => 'boolean', 'is_active' => 'boolean'];
    }
    public function stockMovements() { return $this->hasMany(StockMovement::class); }
    public function saleItems() { return $this->hasMany(SaleItem::class); }
    public function scopeLowStock($query) { return $query->where('tracks_stock', true)->whereColumn('stock', '<=', 'min_stock'); }

    public function getTypeLabelAttribute(): string
    {
        return match ($this->product_type) {
            'pulsa' => 'Pulsa',
            'data' => 'Paket Data',
            default => 'Barang Fisik',
        };
    }
}
