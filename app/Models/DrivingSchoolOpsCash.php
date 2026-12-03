<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DrivingSchoolOpsCash extends Model
{
    protected $table = 'b0862_cash';

    protected $fillable = ['reference_code', 'chase_on', 'approved_flag', 'due_on', 'paid_amount', 'money_state'];

    protected $casts = ['chase_on' => 'date', 'approved_flag' => 'boolean', 'due_on' => 'date', 'paid_amount' => 'decimal:2'];
}
