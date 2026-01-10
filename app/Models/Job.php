<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Job extends Model
{
  protected $fillable = [
        'job_title',
        'description',
        'experience_year',
        'salary',
        'country',
        'state'
  ];
}
