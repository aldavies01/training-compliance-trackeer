<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable(['course_code', 'course_name', 'validity_period_months'])]
class Course extends Model
{
    public function completions(): HasMany
    {
        return $this->hasMany(Completion::class);
    }
}
