<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Activitymodule extends Model
{
    use HasFactory;
     protected $fillable = [
        'task_id',
        'activity_id',
        'category_id',
        'subcategory_id',
        'task_sequence',
        'activity_sequence',
    ];


    public function activity()
    {
        return $this->belongsTo(Activity::class, 'activity_id', 'id');
    }

    public function task()
    {
        return $this->belongsTo(Task::class, 'task_id', 'id');
    }
}
