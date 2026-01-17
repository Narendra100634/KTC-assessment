<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PracticalAssessmentDetail extends Model
{
    use HasFactory;
    protected $fillable = [
        'event_id',
        'participant_id',
        'activity_id',
        'task_id',
        'trainer_id',
        're_status1',
        'avidance1',
        'avidance2',
        'avidance3',
    ];

    public function participant()
    {
        return $this->belongsTo(ParticipantData::class, 'participant_id');
    }

    public function task()
    {
        return $this->belongsTo(Task::class, 'task_id');
    }

    public function activity()
    {
        return $this->belongsTo(Activity::class, 'activity_id');
    }

     public function participantdata()
    {
        return $this->belongsTo(ParticipantData::class, 'participant_id');
    }
}
