<?php

namespace App\Http\Controllers;
use App\Models\Order;
use App\Models\Payment;
use App\Models\UserInvoice;
use App\Models\User_invoice_detail;
use Carbon\Carbon;

use Illuminate\Http\Request;

class ChackoutController extends Controller
{
    public function index(Request $request)
    {
        // Se espera que el orderId se pase como parámetro de la URL
        $orderId = $request->orderId;

        // Consultar la orden junto a sus detalles y el producto relacionado
        $order = Order::with('details.product')->findOrFail($orderId);

        // Retornar la vista de checkout pasando la orden
        return view('layouts.shop.chackout', compact('order'));
    }

    public function finalizeOrder(Request $request)
    {
        // Verificar que se haya seleccionado un método de pago
        if (
            !$request->has('Transfer') &&
            !$request->has('Payments') &&
            !$request->has('Delivery') &&
            !$request->has('Paypal')
        ) {
            return redirect()->back()->with('error', 'Debe seleccionar un método de pago.');
        }

        // Determinar el método de pago según la casilla seleccionada
        if ($request->has('Transfer')) {
            $paymentMethod = 'Transferencia bancaria';
        } elseif ($request->has('Payments')) {
            $paymentMethod = 'Tarjeta de débito';
        } elseif ($request->has('Delivery')) {
            $paymentMethod = 'Tarjeta de crédito';
        } elseif ($request->has('Paypal')) {
            $paymentMethod = 'Efectivo';
        }

        // Obtener el id de la orden (en un campo oculto en el formulario)
        $orderId = $request->input('orderId');
        if (!$orderId) {
            return redirect()->back()->with('error', 'No se encontró la orden.');
        }

        // Recuperar la orden
        $order = Order::with('details')->findOrFail($orderId);

        // 1. Actualizar el status de la orden a "completado"
        $order->status = 'completado';
        $order->save();

        // 2. Crear el Payment
        $amount = $order->details->sum('subtotal');
        $payment = new Payment();
        $payment->order_id = $order->id;
        $payment->date = Carbon::now();
        $payment->payment_method = $paymentMethod;
        $payment->amount = $amount;
        $payment->save();

        // 3. Crear el UserInvoice
        $userInvoice = new UserInvoice();
        $userInvoice->order_id = $order->id;
        $userInvoice->payment_id = $payment->id;
        $userInvoice->date = Carbon::now();
        $userInvoice->total = $amount;
        $userInvoice->issued_at = Carbon::now();
        $userInvoice->save();

        // 4. Crear los detalles de la factura (UserInvoiceDetail)
        foreach ($order->details as $detail) {
            $invoiceDetail = new User_invoice_detail();
            $invoiceDetail->user_invoice_id = $userInvoice->id;
            $invoiceDetail->product_id = $detail->product_id;  // o $detail->product->id si está cargado
            $invoiceDetail->subtotal = $detail->subtotal;
            $invoiceDetail->quantity = $detail->quantity;
            $invoiceDetail->save();
        }

        // Redirigir a la vista invoice pasando el id del user_invoice
        return redirect()->route('invoice.down', ['invoiceId' => $userInvoice->id]);
    }

}

