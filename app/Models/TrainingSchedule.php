<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TrainingSchedule extends Model
{
    protected $fillable = [
        'user_id',
        'training_date',
        'training_time',
        'training_type',
        'target_distance',
        'notes',
        'status',
        'completed_at'
    ];

    protected $casts = [
        'training_date' => 'date',
        'completed_at' => 'datetime'
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}