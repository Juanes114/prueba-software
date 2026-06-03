<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Payment extends Model
{
    public function order()
    {
        return $this->belongsTo(Order::class);
    }

    public function user_invoice()
    {
        return $this->hasOne(UserInvoice::class, 'payment_id');
    }
}
