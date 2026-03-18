<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Artist extends Model
{
    use HasFactory;
    
    protected $fillable = ['name', 'bio', 'genre', 'facebook_url', 'instagram_url', 'youtube_url', 'spotify_url', 'tiktok_url'];

    public function images()
    {
        return $this->hasMany(Image::class);
    }

    public function coverImage()
    {
        return $this->hasOne(Image::class)->where('is_cover', true);
    }
}
