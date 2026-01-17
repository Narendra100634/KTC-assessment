<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ParticipantDetail extends Model
{
    use HasFactory;

    protected $fillable = ['user_participant_id', 'question_id','answer_id','question_status','value'];

    public function questionset()
    {
        return $this->belongsTo(Questionset::class, 'question_id');
    }

    public function participantdata()
    {
        return $this->belongsTo(ParticipantData::class, 'participant_id','user_participant_id');
    }
}
