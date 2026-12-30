<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\Product;

class CartItem extends Model
{
    protected $fillable = [
        'product_id',
        'quantity',
        'size',
    ];

    public function product()
{
    return $this->belongsTo(Product::class);
}
}