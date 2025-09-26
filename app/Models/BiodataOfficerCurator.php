<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class BiodataOfficerCurator extends Model
{
    protected $table = 'biodata_of_officer_curator';

    protected $fillable = [
        'image_name',
        'image_path',
        'file_name',
        'file_path',
        'fullname_english',
        'fullname_hindi',
        'designation',
        'designation_hindi',
        'office',
        'email',
        'created_by',
        'updated_by',
        'created_ip',
        'updated_ip'
    ];

    protected $casts = [
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    /**
     * Get the image URL
     */
    public function getImageUrlAttribute()
    {
        if ($this->image_path) {
            return route('biodata.image', $this->image_path);
        }
        return null;
    }

    /**
     * Get the file URL
     */
    public function getFileUrlAttribute()
    {
        if ($this->file_path) {
            return route('biodata.file', $this->file_path);
        }
        return null;
    }
}
