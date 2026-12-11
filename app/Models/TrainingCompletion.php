<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TrainingCompletion extends Model
{
    protected $fillable = [
        'training_schedule_id',
        'scheduled_date',
        'completed_at'
    ];

    protected $casts = [
        'scheduled_date' => 'date',
        'completed_at' => 'datetime'
    ];

    public function trainingSchedule()
    {
        return $this->belongsTo(TrainingSchedule::class);
    }
}