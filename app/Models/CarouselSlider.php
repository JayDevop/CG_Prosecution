<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CarouselSlider extends Model
{
    protected $table = 'tbl_carouselslider';
    
    protected $fillable = [
        'filepath',
        'description_e',
        'description_h',
        'created_by',
        'created_ip',
        'updated_by',
        'updated_ip'
    ];
    
    protected $casts = [
        'created_at' => 'datetime',
        'updated_at' => 'datetime'
    ];
}
