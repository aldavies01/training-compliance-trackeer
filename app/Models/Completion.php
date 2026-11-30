<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Attributes\Fillable;

#[Fillable(['staff_id', 'course_id', 'completion_date'])]
class Completion extends Model
{
    public function staff(): BelongsTo
    {
        return $this->belongsTo(Staff::class);
    }

    public function course(): BelongsTo
    {
        return $this->belongsTo(Course::class);
    }
}

