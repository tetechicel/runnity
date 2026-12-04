<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CommunitySchedule extends Model
{
    protected $fillable = [
        'community_id',
        'day',
        'time',
    ];

    public function community()
    {
        return $this->belongsTo(Community::class);
    }
}