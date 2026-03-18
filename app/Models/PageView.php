<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PageView extends Model
{
    public $timestamps = false;

    protected $fillable = [
        'session_token',
        'url',
        'title',
        'referrer',
        'time_on_page_seconds',
        'scroll_depth_pct',
    ];
}
