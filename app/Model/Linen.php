<?php

namespace App\Model;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Linen extends Model
{
    use SoftDeletes;


    protected $table = 'linens';

    protected $fillable = ['type_id', 'size', 'material', 'status'];
    
    // Add the column name to the dates array for automatic casting
    protected $dates = ['deleted_at'];
}
