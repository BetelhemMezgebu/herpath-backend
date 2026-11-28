<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Scholarship extends Model
{
    protected $fillable = [
        'title',
        'provider',
        'description',
        'country',
        'education_level',
        'field_of_study',
        'minimum_gpa',
        'deadline',
        'application_url',
        'image',
        'status',
    ];
}