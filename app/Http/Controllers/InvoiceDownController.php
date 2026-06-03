<?php

namespace App\Http\Controllers;
use App\Models\UserInvoice;

use Illuminate\Http\Request;

class InvoiceDownController extends Controller
{
    public function index($invoiceId)
    {
        // Puedes recuperar la factura si la necesitas para mostrar más datos,
        // por ejemplo:
        $invoice = UserInvoice::findOrFail($invoiceId);
        
        // Retorna la vista, pasando el id o la factura completa
        return view('layouts\Shop\invoicedown', compact('invoice'));
    }
}
