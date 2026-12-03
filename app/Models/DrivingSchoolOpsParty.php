<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DrivingSchoolOpsParty extends Model
{
    protected $table = 'b0862_party';

    protected $fillable = ['account_name', 'contact_name', 'window_start', 'tax_amount', 'balance_due', 'approved_flag'];

    protected $casts = ['window_start' => 'datetime', 'tax_amount' => 'decimal:2', 'balance_due' => 'decimal:2', 'approved_flag' => 'boolean'];
}
