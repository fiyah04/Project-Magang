<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PlatformMetric extends Model
{
    protected $fillable = [
        'platform',
        'title',
        'publish_date',
        'content_type',
        'url',
        'views',
        'interactions',
        'likes',
        'comments',
        'subscribers',
    ];
}
