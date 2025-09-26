<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class YoutubeVideoGallery extends Model
{
    protected $table = 'youtube_videos_gallery';
    
    protected $fillable = [
        'video_name',
        'video_link',
        'status',
        'created_by',
        'updated_by',
        'created_ip',
        'updated_ip'
    ];

    protected $casts = [
        'status' => 'boolean',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    /**
     * Get the YouTube video ID from the video link
     */
    public function getVideoIdAttribute()
    {
        if (!$this->video_link) {
            return null;
        }

        // Extract video ID from various YouTube URL formats
        $patterns = [
            '/(?:youtube\.com\/watch\?v=|youtu\.be\/|youtube\.com\/embed\/)([a-zA-Z0-9_-]{11})/',
            '/youtube\.com\/v\/([a-zA-Z0-9_-]{11})/',
        ];

        foreach ($patterns as $pattern) {
            if (preg_match($pattern, $this->video_link, $matches)) {
                return $matches[1];
            }
        }

        return null;
    }

    /**
     * Get the YouTube thumbnail URL
     */
    public function getThumbnailUrlAttribute()
    {
        $videoId = $this->getVideoIdAttribute();
        return $videoId ? "https://img.youtube.com/vi/{$videoId}/maxresdefault.jpg" : null;
    }

    /**
     * Get the YouTube embed URL
     */
    public function getEmbedUrlAttribute()
    {
        $videoId = $this->getVideoIdAttribute();
        return $videoId ? "https://www.youtube.com/embed/{$videoId}" : null;
    }
}
