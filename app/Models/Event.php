<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Event extends Model
{
    protected $fillable = [
        'name',
        'city',
        'description',
        'location',
        'venue',
        'event_date',
        'registration_deadline',
        'registration_fee',
        'categories',
        'payment_instructions',
        'poster'
    ];

    protected $casts = [
        'event_date' => 'datetime',
        'registration_deadline' => 'datetime',
        'registration_fee' => 'decimal:2'
    ];

    public function registrations()
    {
        return $this->hasMany(EventRegistration::class);
    }

}
