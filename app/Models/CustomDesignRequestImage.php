<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CustomDesignRequestImage extends Model
{
    protected $fillable = ['custom_design_request_id', 'image_path', 'order'];

    public function customDesignRequest()
    {
        return $this->belongsTo(CustomDesignRequest::class);
    }
}