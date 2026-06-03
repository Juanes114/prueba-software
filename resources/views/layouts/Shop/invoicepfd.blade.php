<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Factura #{{ $invoice->id }}</title>
    <style>
        /* Estilos básicos para la factura */
        body { font-family: Arial, sans-serif; font-size: 12px; }
        .invoice-box { max-width: 800px; margin: auto; padding: 30px; border: 1px solid #eee; }
        .invoice-box table { width: 100%; line-height: inherit; text-align: left; border-collapse: collapse; }
        .invoice-box table td { padding: 5px; vertical-align: top; }
        .invoice-box table tr.heading td { background: #f5f5f5; border-bottom: 1px solid #ddd; font-weight: bold; }
        .invoice-box table tr.item td { border-bottom: 1px solid #eee; }
        .text-right { text-align: right; }
    </style>
</head>
<body>
    <div class="invoice-box">
        <h2>Factura #{{ $invoice->id }}</h2>
        <p>Fecha: {{ $invoice->date }}</p>
        <p>Total: ${{ number_format($invoice->total, 2) }}</p>
        <table>
            <tr class="heading">
                <td>Producto</td>
                <td>Nombre</td>
                <td>Cantidad</td>
                <td>Precio Unitario</td>
                <td>Subtotal</td>
            </tr>
            @foreach($invoice->order->details as $detail)
            <tr class="item">
                <td>
                    <img src="{{ asset($detail->product->image ?? 'img/default.jpg') }}" alt="{{ $detail->product->name }}" style="width:50px;height:50px;">
                </td>
                <td>{{ $detail->product->name }}</td>
                <td>{{ $detail->quantity }}</td>
                <td>${{ number_format($detail->product->price, 2) }}</td>
                <td>${{ number_format($detail->subtotal, 2) }}</td>
            </tr>
            @endforeach
        </table>
    </div>
</body>
</html>

