<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ProductStone extends Model
{
    protected $fillable = [
        'product_id', 'stone_type', 'stone_count', 'order',
    ];

    public function product()
    {
        return $this->belongsTo(Product::class);
    }
}