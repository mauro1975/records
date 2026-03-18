<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PerformanceLog extends Model
{
    public $timestamps = false;

    protected $fillable = [
        'session_token',
        'url',
        'load_time_ms',
        'ttfb_ms',
        'dom_interactive_ms',
        'js_error',
    ];
}
