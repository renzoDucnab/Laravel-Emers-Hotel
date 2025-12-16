<?php

namespace App\Model;

use Illuminate\Database\Eloquent\Model;

class Transaction extends Model
{
    protected $table = 'transactions';

    protected $fillable = ['bank_id', 'user_id', 'transaction_id', 'transaction_type', 'proof_payment', 'status'];
}
