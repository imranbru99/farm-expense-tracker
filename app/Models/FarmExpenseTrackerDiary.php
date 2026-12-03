<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class FarmExpenseTrackerDiary extends Model
{
    protected $table = 'b0504_diary';

    protected $fillable = ['entry_title', 'happened_at', 'owner_name', 'witness_name', 'public_flag', 'next_step'];

    protected $casts = ['happened_at' => 'datetime', 'public_flag' => 'boolean'];
}
