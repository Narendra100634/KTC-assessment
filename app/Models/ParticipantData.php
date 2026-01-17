<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ParticipantData extends Model
{
    use HasFactory;
    protected $table = 'participant_datas';
    protected $fillable = [
        'event_id',
        'participant_id',
        'participant_name',
        'image',
        'trainer_id',
        'participant_reason',
    ];

    public function assessments()
    {
        return $this->hasMany(PracticalAssessmentDetail::class, 'participant_id');
    }

    public function participantdetail()
    {
        return $this->hasMany(ParticipantDetail::class, 'user_participant_id', 'participant_id'); 
    }

    public function paracticalassessmentdetail()
    {
        return $this->hasMany(PracticalAssessmentDetail::class, 'participant_id'); 
    }
}
