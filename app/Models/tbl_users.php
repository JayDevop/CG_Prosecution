<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class tbl_users extends Model
{
     use HasFactory;

    protected $primaryKey = 'user_id';
    // Disable automatic timestamps (created_at and updated_at)
    public $timestamps = false;

    protected $table = 'tbl_users'; // Define the table name

    protected $fillable = [
        'password_valid_at'

    ];
}
