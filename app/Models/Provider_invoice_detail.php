<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Provider_invoice_detail extends Model
{
    public function supplierInvoice()
    {
        return $this->belongsTo(Provider_invoice::class, 'supplier_invoice_id');
    }

    public function supply()
    {
        return $this->belongsTo(Supply::class, 'supply_id');
    }
}
