<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Transaction extends Model
{
    protected $fillable = [
        'user_id',
        'crypto_id',
        'type',
        'amount_usd',
        'quantity',
    ];
}
