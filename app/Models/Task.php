<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Task extends Model
{
    use HasFactory;
    protected $fillable = [
        'name',
        'description',
        'status',
    ];


    public function activities()
    {
        return $this->hasMany(Activity::class, 'task_id');
    }

    public function assessments()
    {
        return $this->hasMany(PracticalAssessmentDetail::class, 'task_id');
    }


    public function activityModules()
    {
        return $this->hasMany(ActivityModule::class, 'task_id', 'id');
    }

    // public function activities()
    // {
    //     return $this->hasManyThrough(
    //         Activity::class, 
    //         ActivityModule::class, 
    //         'task_id', 
    //         'id',     
    //         'id',     
    //         'activity_id' 
    //     );
    // }

}
