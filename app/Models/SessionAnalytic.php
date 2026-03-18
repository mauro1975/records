<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SessionAnalytic extends Model
{
    public $timestamps = false;

    protected $table = 'sessions_analytics';

    protected $fillable = [
        'session_token',
        'ip_hash',
        'country',
        'region',
        'device_type',
        'os',
        'browser',
        'screen_width',
        'screen_height',
        'language',
    ];
}
