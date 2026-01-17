<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TraineeFeedback extends Model
{
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'event_id',
        'participant_id',
        'language',
        'training_content',            
        'content_was_organized',
        'duration',
        'knowledge',
        'concepts',
        'satisfaction',
        'safe_use_of_equipment',
        'participants',
        'instructions',
        'training_meet_your_expectations',
        'perform_your_duties',
        'suggestion',
    ];

}
