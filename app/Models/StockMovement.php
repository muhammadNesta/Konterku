<?php

namespace App\\Models;

use Illuminate\\Database\\Eloquent\\Model;

class StockMovement extends Model
{
    protected $fillable = ['product_id','user_id','movement_type','quantity','stock_before','stock_after','reference','note'];
    public function product() { return $this->belongsTo(Product::class); }
    public function user() { return $this->belongsTo(User::class); }
}
