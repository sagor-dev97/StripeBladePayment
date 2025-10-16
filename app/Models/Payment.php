<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Payment extends Model
{
   protected $fillable = [
    'product_name',
    'amount',
    'currency',
    'stripe_charge_id',
    'status',
];

}
