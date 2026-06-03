<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class UserInvoice extends Model
{
    public function order()
    {
        return $this->belongsTo(Order::class);
    }

    public function payment()
    {
        return $this->belongsTo(Payment::class);
    }

    public function user_invoice_detail()
    {
        return $this->hasMany(User_invoice_detail::class);
    }
    public function provider()
    {
        return $this->belongsTo(Provider::class);
    }
}
