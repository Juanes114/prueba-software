<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    public function details()
    {
        return $this->hasMany(Order_Detail::class);
    }

    public function recipes()
    {
        return $this->hasMany(Recipe::class);
    }

    public function customerInvoiceDetails()
    {
        return $this->hasMany(User_invoice_detail::class);
    }

}
