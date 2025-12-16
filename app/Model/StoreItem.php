<?php

namespace App\Model;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class StoreItem extends Model
{
    use SoftDeletes;


    protected $table = 'store_items';

    protected $fillable = ['name', 'category_id', 'price', 'status'];
    
    protected $dates = ['deleted_at'];
}
