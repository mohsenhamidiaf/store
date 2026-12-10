<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Slider extends Model
{
    protected $fillable = [
        'title', 
        'subtitle', 
        'button_text', 
        'link', 
        'image', 
        'sort_order', 
        'is_active',
    ];
    protected $casts = [
        'title'         => 'array',
        'subtitle'      => 'array',
        'button_text'   => 'array',
        'is_active'     => 'boolean',
    ];
}
