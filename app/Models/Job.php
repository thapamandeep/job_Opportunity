<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Job extends Model
{
  protected $fillable = [
     'Title_Of_Job',
        'Discription',
        'Experience_year',
        'Salary',
        'Country',
        'State',
  ];
}
