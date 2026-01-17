<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Questionmodule extends Model
{
    use HasFactory;

    protected $fillable = [
        
        'questionset_id',
        'subcategory_id',
        'category_id',
        'sequence',
        
    ];
}