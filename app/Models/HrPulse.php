<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class HrPulse extends Model
{
    protected $table = 'hr_pulses';

    protected $fillable = ['month', 'headcount', 'open_roles', 'out_week'];

    protected $casts = [];
}
