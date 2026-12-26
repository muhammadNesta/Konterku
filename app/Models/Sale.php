<?php

namespace App\\Models;

use Illuminate\\Database\\Eloquent\\Model;

class Sale extends Model
{
    protected $fillable = ['invoice_number','cashier_id','customer_name','total','payment_method','paid_amount','change_amount','status'];
    protected function casts(): array { return ['total' => 'decimal:2','paid_amount' => 'decimal:2','change_amount' => 'decimal:2']; }
    public function cashier() { return $this->belongsTo(User::class, 'cashier_id'); }
    public function items() { return $this->hasMany(SaleItem::class); }
}
