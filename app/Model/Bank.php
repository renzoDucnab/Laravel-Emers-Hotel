<?php

namespace App\Model;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Bank extends Model
{
    use SoftDeletes;
    
    protected $table = 'banks';

    protected $fillable = ['bank_qr', 'bank_name', 'bank_number'];
    
    protected $dates = ['deleted_at'];
}
