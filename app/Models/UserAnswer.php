<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class UserAnswer extends Model
{
    use HasFactory;

    protected $fillable = [
        'participant_id', 
        'kots_id', 
        'training_module',
        'module_id',
        'participant_name',
        'image',
        'health_declaration_id',
        'language_id',
        'contract_id', 
        'instruction_id', 
        'health_declaration_answer1',
        'health_declaration_answer2',
        'health_declaration_answer3',
        'health_declaration_answer4',
        'health_declaration_answer5',
        'health_declaration_answer6',
        'health_declaration_answer7',
        'health_declaration_answer8',
        'health_declaration_answer9',
        'health_declaration_answer10',
        'health_declaration_answer11',
        'health_declaration_answer12',
    ];
}
