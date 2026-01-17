<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class EventDetail extends Model
{
    use HasFactory;

    protected $fillable = [
        'event_id',
        'title_master_id',
        'event_title',
        'trainer_id',
        'assign_moderator',
        'cordinator_email',
        'status_assign_modration',
    ];
}
