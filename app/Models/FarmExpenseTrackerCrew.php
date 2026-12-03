<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class FarmExpenseTrackerCrew extends Model
{
    protected $table = 'b0504_crew';

    protected $fillable = ['crew_name', 'role_title', 'station_name', 'skill_name', 'overtime_ok', 'badge_code'];

    protected $casts = ['overtime_ok' => 'boolean'];
}
