<?php

namespace App\Model;

use Illuminate\Database\Eloquent\Model;

class EmployeeSchedule extends Model
{
    
    protected $table = 'employee_schedules';

    protected $fillable = ['user_id', 'time_from', 'time_to'];
}
