<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MediaAsset extends Model
{
    protected $fillable = [
        'type','name','path','meta'
    ];

    protected $casts = [
        'meta' => 'array',
    ];
}
