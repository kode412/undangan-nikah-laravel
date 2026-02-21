<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class InvitationEvent extends Model
{
    protected $fillable = [
        'invitation_id', 'type', 'date', 'start_time', 'end_time', 
        'location_name', 'location_address', 'location_url'
    ];

    protected $casts = [
        'date' => 'date',
    ];

    public function invitation(): \Illuminate\Database\Eloquent\Relations\BelongsTo
    {
        return $this->belongsTo(Invitation::class);
    }
}
