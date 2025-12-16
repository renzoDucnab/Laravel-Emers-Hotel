<?php

namespace App\Model;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class RestaurantItem extends Model
{
    use SoftDeletes;


    protected $table = 'restaurant_items';

    protected $fillable = ['name', 'category_id', 'price', 'status'];
    
    protected $dates = ['deleted_at'];
}
