<?php

namespace App\Model;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Order extends Model
{
    use SoftDeletes;


    protected $table = 'orders';

    protected $fillable = ['employee_id', 'room_booking_id', 'store_item_id','order_qty'];
    
    protected $dates = ['deleted_at'];
}
