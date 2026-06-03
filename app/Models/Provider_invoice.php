<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Provider_invoice extends Model
{
    public function provider()
    {
        return $this->belongsTo(Provider::class);
    }

    public function details()
    {
        return $this->hasMany(Provider_invoice_detail::class);
    }
}
