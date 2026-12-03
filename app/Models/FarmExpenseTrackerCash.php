<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class FarmExpenseTrackerCash extends Model
{
    protected $table = 'b0504_cash';

    protected $fillable = ['money_title', 'payer_name', 'paid_amount', 'method_name', 'chase_on', 'currency_code'];

    protected $casts = ['paid_amount' => 'decimal:2', 'chase_on' => 'date'];
}
