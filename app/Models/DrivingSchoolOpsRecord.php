<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DrivingSchoolOpsRecord extends Model
{
    protected $table = 'b0862_record';

    protected $fillable = ['job_title', 'booked_for', 'charge_amt', 'finished', 'desk_note', 'quantity_count'];

    protected $casts = ['booked_for' => 'datetime', 'charge_amt' => 'decimal:2', 'finished' => 'boolean'];
}
