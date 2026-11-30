<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Attributes\Fillable;

#[Fillable(['employee_number','first_name', 'last_name', 'job_title', 'team'])]

class Staff extends Model
{
    //
}
