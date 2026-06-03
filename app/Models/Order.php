<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function payment()
    {
        return $this->hasOne(Payment::class);
    }

    public function details()
    {
        return $this->hasMany(Order_Detail::class);
    }

    public function user_invoice()
    {
        return $this->hasOne(UserInvoice::class);
    }


    
}
