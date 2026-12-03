<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class FarmExpenseTrackerSupply extends Model
{
    protected $table = 'b0504_supply';

    protected $fillable = ['supplier_name', 'sku_code', 'pack_qty', 'lead_days', 'preferred', 'contract_until'];

    protected $casts = ['preferred' => 'boolean', 'contract_until' => 'date'];
}
