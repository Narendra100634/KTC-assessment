<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Activity extends Model
{
    use HasFactory;
    protected $fillable = [
        'category_id',
        'event_id',
        'task_id',
        'name',
        'description',
        'status',
    ];

    public function task()
    {
        return $this->belongsTo(Task::class, 'task_id');
    }

    public function assessments()
    {
        return $this->hasMany(PracticalAssessmentDetail::class, 'activity_id');
    }

}
