<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Questionset extends Model
{
    use HasFactory;

    protected $fillable = [
        'language_id',
        'question_text',
        'status',
    ];
    public function subcategories()
    {
        return $this->belongsToMany(Subcategory::class, 'question_module');
    }

    public function participantdetail()
    {
        return $this->hasMany(ParticipantDetail::class, 'question_id');
    }

    public function postassesments()
    {
        return $this->hasMany(PostAssesments::class, 'question_id');
    }


}