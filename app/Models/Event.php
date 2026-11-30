<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Event extends Model
{
    protected $fillable = [
        'name',
        'description',
        'location',
        'event_date',
        'registration_fee',
        'payment_instructions',
        'poster'
    ];

    protected $casts = [
        'event_date' => 'datetime',
        'registration_fee' => 'decimal:2'
    ];

    public function registrations()
    {
        return $this->hasMany(EventRegistration::class);
    }
}