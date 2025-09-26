<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Introduction extends Model
{
    protected $table = 'tbl_introduction';
    
    protected $fillable = [
        'heading_hindi',
        'heading_english',
        'introduction_hindi',
        'introduction_english',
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
