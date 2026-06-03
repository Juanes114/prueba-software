<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Recipe extends Model
{
    public function product()
    {
        return $this->belongsTo(Product::class);
    }

    public function supplies()
    {
        return $this->belongsToMany(Supply::class);
    }
}
