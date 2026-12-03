<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DrivingSchoolOpsDiary extends Model
{
    protected $table = 'b0862_diary';

    protected $fillable = ['location_name', 'follow_up_on', 'attachment_ref', 'minutes_spent', 'next_step', 'diary_note'];

    protected $casts = ['follow_up_on' => 'date'];
}
