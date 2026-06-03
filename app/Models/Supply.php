<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Supply extends Model
{
    public function inventory()
    {
        return $this->hasOne(Inventory::class);
    }

    public function providers()
    {
        return $this->belongsToMany(Provider::class);
    }

    public function recipes()
    {
        return $this->belongsToMany(Recipe::class);
    }

    public function provider_invoice_detail()
    {
        return $this->hasMany(Provider_invoice_detail::class);
    }
}
