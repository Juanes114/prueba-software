<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\UserInvoice;
use App\Models\Provider;
use App\Models\Order;
use App\Models\Payment;
use Barryvdh\DomPDF\Facade\Pdf;


class InvoiceController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //
        $invoices = UserInvoice::all();
        $providers = Provider::all();
        return view('invoices.index', compact('invoices', 'providers'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $providers = Provider::all();
        $orders = Order::all(); 
        $payments = Payment::all(); 
        return view('invoices.create', compact('providers', 'orders', 'payments'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'total' => 'required|numeric',
            'order_id' => 'required|exists:orders,id',
            'payment_id' => 'required|exists:payments,id',
        ]);

        $invoice = new UserInvoice();
        $invoice->date = $request->date;
        $invoice->total = $request->total;
        $invoice->order_id = $request->order_id;
        $invoice->payment_id = $request->payment_id;
        $invoice->save();
        return redirect()->route('invoices.index');
    }


    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
        $invoice = UserInvoice::find($id);
        return view('invoices.show', compact('invoice'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $invoices = UserInvoice::find($id);
        $providers = Provider::all();
        $orders = Order::all(); 
        $payments = Payment::all(); 
        return view('invoices.edit', compact('invoices', 'providers', 'orders', 'payments'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $request->validate([
            'total' => 'required|numeric',
            'order_id' => 'required|exists:orders,id',
            'payment_id' => 'required|exists:payments,id',
        ]);

        $invoice = UserInvoice::find($id);

        if (!$invoice) {
            return redirect()->route('invoices.index')->with('error', 'Invoice not found.');
        }

        $invoice->date = $request->date;
        $invoice->total = $request->total;
        $invoice->order_id = $request->order_id;
        $invoice->payment_id = $request->payment_id;
        $invoice->save();

        return redirect()->route('invoices.index')->with('success', 'Invoice updated successfully.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
        $invoice = UserInvoice::find($id);
        $invoice->delete();
        return redirect()->route('invoices.index');
    }

    // Método para descargar la factura PDF
    public function downloadInvoice($invoiceId)
    {
        // Recuperar la factura con sus detalles y producto asociado
        $invoice = UserInvoice::with('order.details.product')->findOrFail($invoiceId);
        
        // Cargar la vista invoicepdf.blade.php pasándole la factura
        $pdf = Pdf::loadView('layouts\Shop\invoicepfd', compact('invoice'));
        
        // Descargar el PDF con un nombre personalizado
        return $pdf->download('factura_'.$invoiceId.'.pdf');
    }
}
