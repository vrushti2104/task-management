<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Tasks extends Model
{
   use SoftDeletes;
   protected $fillable =  [
      'title',
      'description',
      'status',
      'priority',
      'due_date'
   ];
}
