<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class FarmExpenseTrackerRecord extends Model
{
    protected $table = 'b0504_record';

    protected $fillable = ['field_code', 'crop_name', 'irrigated', 'channel_name', 'handler_name', 'external_ref'];

    protected $casts = ['irrigated' => 'boolean'];
}
