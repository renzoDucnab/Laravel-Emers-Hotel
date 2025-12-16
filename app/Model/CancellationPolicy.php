<?php

namespace App\Model;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class CancellationPolicy extends Model
{  
    use SoftDeletes;

    protected $table = 'cancellation_policy';

    protected $fillable = ['name', 'hours_before_cancellation', 'refund_percentage'];

    protected $dates = ['deleted_at'];
}
