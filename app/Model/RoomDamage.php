<?php

namespace App\Model;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class RoomDamage extends Model
{  
    use SoftDeletes;
    
    protected $table = 'room_damages';

    protected $fillable = ['name', 'amount', 'status'];

    protected $dates = ['deleted_at'];
}
