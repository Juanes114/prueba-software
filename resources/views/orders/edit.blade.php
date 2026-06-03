@extends('layouts.admin')

@section('content')
    <div class="card mt-4">
        <div>
            <h4> Orden de {{$user->name}} </h4>
        </div>
        <div class="card-body">
            <form id="orderform" action="{{route('orders.update', $order->id)}}" method="post">
                <table id="ordersTable" class="table table-bordered">
                    @csrf
                    @method('PUT')
                    <thead>
                        <tr>
                            <th>Nombre</th>
                            <th>Cantidad</th>
                        </tr>
                    </thead>
                    <tbody id="ordersTable">
                        @foreach($order_details as $order_detail)
                            <tr>
                                <td>{{ $order_detail->product->name }}</td>
                                <td>
                                    <input type="number" name="order_detail[{{ $order_detail->id }}][quantity]" min="1" value="{{ $order_detail->quantity }}">
                                    <input type="hidden" name="order_detail[{{ $order_detail->id }}][id]" value="{{ $order_detail->id }}">
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
                <button type="submit" class="btn btn-success">Actualizar producto</button>
                <a href="{{route('orders.index')}}" class="btn btn-secondary">Regresar</a> 
            </form>          
        </div>
    </div>
    <script>
        document.addEventListener("DOMContentLoaded", function() {
            new simpleDatatables.DataTable("#ordersTable");
        });
    </script>
    @endsection
