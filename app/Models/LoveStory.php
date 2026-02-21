<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class LoveStory extends Model
{
    protected $fillable = [
        'invitation_id', 'date', 'title', 'story', 'image_path', 'order'
    ];

    protected $casts = [
        'date' => 'date',
    ];

    public function invitation(): \Illuminate\Database\Eloquent\Relations\BelongsTo
    {
        return $this->belongsTo(Invitation::class);
    }
}
