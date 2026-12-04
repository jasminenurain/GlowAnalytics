<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Respondent extends Model
{
    protected $table = 'respondents';

    protected $fillable = [
        'name',
        'age',
        'gender',
        'skin_type',
        'occupation',
    ];
}