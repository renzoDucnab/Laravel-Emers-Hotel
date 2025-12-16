<?php

namespace App\Model;

use Illuminate\Database\Eloquent\Model;

class Setting extends Model
{
    protected $table = 'settings';


    protected $fillable = ['company_logo', 'company_name', 'company_address', 'company_email', 'company_phone'];
}
