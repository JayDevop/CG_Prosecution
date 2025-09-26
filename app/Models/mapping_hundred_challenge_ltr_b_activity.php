<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class mapping_hundred_challenge_ltr_b_activity extends Model
{
     use HasFactory;

    protected $primaryKey = 'challenge_ltr_b_activity_id';
    // Disable automatic timestamps (created_at and updated_at)
    public $timestamps = false;

    protected $table = 'mapping_hundred_challenge_ltr_b_activity'; // Define the table name

    protected $fillable = [
        'challenge_ltr_b_activity_id',
        'challenge_ltr_b_id',
        'pahal_hetu_prakriya',
        'prakriya_hetu_time_limit',
        'officer_name',
        'officer_designation',
        'officer_mobile',
        'created_by',
        'created_ip',
        'created_datetime',
        'updated_by',
        'updated_datetime',
        'updated_ip'

    ];
}
