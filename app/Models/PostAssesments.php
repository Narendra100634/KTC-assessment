<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PostAssesments extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_participant_id',
        'question_id',
        'answer_id',
        'question_status',
        'value',
    ];
    public function subcategories()
    {
        return $this->belongsToMany(Subcategory::class, 'question_module');
    }

    public function questionset()
    {
        return $this->belongsTo(Questionset::class, 'question_id');
    }
}