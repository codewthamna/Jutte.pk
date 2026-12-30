<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    protected $fillable = [
    'name',
    'category',
    'description',
    'price',
    'sale_price',
    'image',
    'stock',
    'is_active',
];
}
