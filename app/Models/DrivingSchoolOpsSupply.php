<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DrivingSchoolOpsSupply extends Model
{
    protected $table = 'b0862_supply';

    protected $fillable = ['warehouse_name', 'tax_number', 'last_cost', 'lead_days', 'next_delivery', 'contract_until'];

    protected $casts = ['last_cost' => 'decimal:2', 'next_delivery' => 'date', 'contract_until' => 'date'];
}
