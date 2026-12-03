<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class FarmExpenseTrackerParty extends Model
{
    protected $table = 'b0504_party';

    protected $fillable = ['account_name', 'contact_name', 'credit_ok', 'quantity_count', 'money_amount', 'tax_amount'];

    protected $casts = ['credit_ok' => 'boolean', 'money_amount' => 'decimal:2', 'tax_amount' => 'decimal:2'];
}
