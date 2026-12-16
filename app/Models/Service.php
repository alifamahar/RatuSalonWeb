<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Service extends Model
{
    protected $fillable = [
        'category',
        'subcategory',
        'name',
        'description',
        'price',
        'duration_minutes',
    ];
}
