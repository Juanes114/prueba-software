<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Provider_supply extends Model
{
    public function provider()
    {
        return $this->belongsTo(Provider::class);
    }

    public function supply()
    {
        return $this->belongsTo(Supply::class);
    }
}
