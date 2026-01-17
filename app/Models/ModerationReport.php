<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ModerationReport extends Model
{
    use HasFactory;

    protected $fillable = [
        'event_id',
        'participant_id',
        'learner_id_number',
        'declaration_authenticity',
        'medical_self_declaration',
        'assessment_contract',
        'test_marked_correctly',
        'total_marks_counted_correctly',
        'practical_assessment_test_marked_correctly',
        'feedback_assessment_completed_by_learner',
        'learner_assessor_signed',
        'pass_fail_status_of_learner_before',
        'pass_fail_status_of_learner_after',
        'moderatior_id',
        'moderatior_omment',
        'assessor_id',
        'assessor_omment',
    ];
}
