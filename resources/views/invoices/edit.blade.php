@extends('layouts.admin')

@section('content')
<div class="card mt-4">
    <div class="card-header">
        <h4>Editar Factura</h4>
    </div>
    <div class="card-body">
        <form id="invoiceForm" action="{{ route('invoices.update', $invoices->id) }}" method="POST">
            @csrf
            @method('PUT')
            
            <div class="mb-3">
                <label for="invoiceDate" class="form-label">Fecha de Factura</label>
                <input type="date" id="invoiceDate" name="date" class="form-control" value="{{ $invoices->date }}" required>
            </div>

            <div class="mb-3">
                <label for="totalAmount" class="form-label">Total</label>
                <input type="number" id="totalAmount" name="total" class="form-control" value="{{ $invoices->total }}" required>
            </div>

            <div class="mb-3">
                <label for="order_id" class="form-label">ID de Orden</label>
                <select name="order_id" class="form-control" required>
                    <option value="">Seleccione una orden</option>
                    @foreach($orders as $order)
                        <option value="{{ $order->id }}" {{ $invoices->order_id == $order->id ? 'selected' : '' }}>{{ $order->id }}</option>
                    @endforeach
                </select>

                @error('order_id')
                    <div class="text-danger">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-3">
                <label for="payment_id" class="form-label">ID de Pago</label>
                <select name="payment_id" class="form-control" required>
                    <option value="">Seleccione un pago</option>
                    @foreach($payments as $payment)
                        <option value="{{ $payment->id }}" {{ $invoices->payment_id == $payment->id ? 'selected' : '' }}>{{ $payment->id }}</option>
                    @endforeach
                </select>

                @error('payment_id')
                    <div class="text-danger">{{ $message }}</div>
                @enderror
            </div>

            <button type="submit" class="btn btn-success">Actualizar Factura</button>
            <a href="{{ route('invoices.index') }}" class="btn btn-secondary">Cancelar</a>
        </form>
    </div>
</div>
@endsection