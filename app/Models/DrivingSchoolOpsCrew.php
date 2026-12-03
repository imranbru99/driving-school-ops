<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DrivingSchoolOpsCrew extends Model
{
    protected $table = 'b0862_crew';

    protected $fillable = ['emergency_name', 'language_name', 'hourly_rate', 'active_crew', 'review_on', 'crew_note'];

    protected $casts = ['hourly_rate' => 'decimal:2', 'active_crew' => 'boolean', 'review_on' => 'date'];
}
