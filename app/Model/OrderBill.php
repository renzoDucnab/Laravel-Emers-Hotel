<?php

namespace App\Model;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class OrderBill extends Model
{
    
    protected $table = 'order_bills';

    protected $fillable = ['order_ids', 'employee_id', 'room_booking_id','grand_total','total_purchase_item','discount','status'];
    
    protected $dates = ['deleted_at'];
}
