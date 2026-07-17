<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PlatformMetric extends Model
{
    protected $fillable = [
        'platform',
        'category',
        'title',
        'publish_date',
        'content_type',
        'url',
        'views',
        'interactions',
        'like',
        'comment',
        'share',
        'subscribers',
        'peak_viewers', // added peak_viewers since it was in migration
    ];
}
