<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PricingSetting extends Model
{
    protected $fillable = ['key', 'label', 'value'];

    public static function getRate(string $key, float $default = 0): float
    {
        return static::where('key', $key)->value('value') ?? $default;
    }
}