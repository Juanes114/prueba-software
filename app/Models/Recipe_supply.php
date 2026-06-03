<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Recipe_supply extends Model
{
    public function recipe()
    {
        return $this->belongsTo(Recipe::class);
    }

    public function supply()
    {
        return $this->belongsTo(Supply::class);
    }
}
