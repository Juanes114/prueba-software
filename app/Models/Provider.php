<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Provider extends Model
{
    public function supplies()
    {
        return $this->belongsToMany(Supply::class);
    }

    public function provide_invoices()
    {
        return $this->hasMany(Provider_invoice::class);
    }

    public function providerSupplies()
    {
        return $this->hasMany(Provider_supply::class);
    }
}
