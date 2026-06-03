<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class User_invoice_detail extends Model
{
    public $timestamps = false;
    public function user_invoice()
    {
        return $this->belongsTo(UserInvoice::class);
    }

    public function product()
    {
        return $this->belongsTo(Product::class);
    }
}
