<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Image extends Model
{
    protected $fillable = ['artist_id', 'img_url', 'is_cover'];

    public function artist()
    {
        return $this->belongsTo(Artist::class);
    }
}
