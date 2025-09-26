<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class tbl_hundred_challenge_ltr_b extends Model
{
     use HasFactory;

    protected $primaryKey = 'challenge_ltr_b_id';
    // Disable automatic timestamps (created_at and updated_at)
    public $timestamps = false;

    protected $table = 'tbl_hundred_challenge_ltr_b'; // Define the table name

    protected $fillable = [
        'challenge_ltr_b_id',
        'challenge_ltr_b_code',
        'department_id',
        'prathmik_pahal',
        'udeshya',
        'remark',
        'created_by',
        'created_ip',
        'created_datetime',
        'updated_by',
        'updated_datetime',
        'updated_ip'

    ];
}
