<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\TrainingCompletion;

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
        'completed_at',
        'repeat_type',
        'repeat_days'
    ];

    protected $casts = [
        'training_date' => 'date',
        'completed_at' => 'datetime',
        'repeat_days' => 'array'
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function completions()
    {
        return $this->hasMany(TrainingCompletion::class);
    }
}