<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CustomDesignRequest extends Model
{
    use HasFactory;

   protected $fillable = [
        'product_id',
        'title',
        'user_id',
        'notes',
        'reference_image',
        'status',
        'weight_grams',
        'gross_weight',
        'metal_type',
        'purity',
        'size',
        'gender',
        'wants_diamond',
        'diamond_carat',
        'diamond_count',
        'diamond_clarity',
        'diamond_colour',
        'diamond_shape',
        'diamond_setting',
        'diamond_value',
        'wants_stone',
        'stone_type',
        'stone_carat',
        'metal_colour',
        'earring_height',
        'earring_width',
        'stone_weight_carat',
        'admin_metal_weight',
        'admin_metal_rate_per_gram',
        'metal_value',
        'making_charges',
        'stone_value',
        'admin_discount_amount',
        'gst_amount',
        'grand_total',
        'admin_remarks',
        'quoted_at',
    ];

    protected $casts = [
        'quoted_at' => 'datetime',
    ];

    public function getisquotedattribute(): bool
    {
        return !is_null($this->quoted_at) && (float) $this->grand_total > 0;
    }

    public function product()
    {
        return $this->belongsTo(Product::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function images()
    {
        return $this->hasMany(CustomDesignRequestImage::class)->orderBy('order');
    }

    public function stones()
    {
        return $this->hasMany(CustomDesignRequestStone::class)->orderBy('order');
    }
}