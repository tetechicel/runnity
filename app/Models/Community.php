<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Community extends Model
{
    protected $fillable = [
        'city_id',
        'name',
        'category',
        'description',
        'location',
        'schedule',
        'whatsapp_url',
        'instagram_url',
        'image'
    ];

    public function city()
    {
        return $this->belongsTo(City::class);
    }
}