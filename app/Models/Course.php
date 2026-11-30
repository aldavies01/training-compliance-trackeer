<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Attributes\Fillable;

#[Fillable(['course_code', 'course_name', 'validity_period_months'])]
class Course extends Model
{
    //
}
