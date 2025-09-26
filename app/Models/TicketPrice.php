<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TicketPrice extends Model
{
    protected $table = 'tbl_ticket_price';
    
    protected $fillable = [
        'description',
        'description_hindi',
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
