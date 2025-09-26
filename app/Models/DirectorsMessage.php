<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DirectorsMessage extends Model
{
    protected $table = 'tbl_directors_message';
    
    protected $fillable = [
        'heading_hindi',
        'heading_english',
        'message_hindi',
        'message_english',
        'created_by',
        'updated_by',
        'created_ip',
        'updated_ip'
    ];

    protected $casts = [
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];
}
