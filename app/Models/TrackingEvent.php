<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TrackingEvent extends Model
{
    public $timestamps = false;

    protected $table = 'events';

    protected $fillable = [
        'session_token',
        'event_type',
        'element',
        'url',
        'meta',
    ];

    protected $casts = [
        'meta' => 'array',
    ];
}
