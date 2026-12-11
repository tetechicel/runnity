<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\User;

class WebsiteRating extends Model
{
    protected $fillable = [
        'user_id',
        'rating',
        'feedback'
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}