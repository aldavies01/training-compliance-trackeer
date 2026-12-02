<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Relations\HasMany;


#[Fillable(['employee_number','first_name', 'last_name', 'job_title', 'team'])]

class Staff extends Model
{
    use SoftDeletes;

    public function completions(): HasMany
    {
        return $this->hasMany(Completion::class);
    }
}
