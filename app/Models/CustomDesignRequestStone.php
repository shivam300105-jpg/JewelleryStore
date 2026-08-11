<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CustomDesignRequestStone extends Model
{
    protected $fillable = ['custom_design_request_id', 'stone_type', 'stone_count', 'order'];

    public function customDesignRequest()
    {
        return $this->belongsTo(CustomDesignRequest::class);
    }
}