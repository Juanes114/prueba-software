@extends('layouts.admin')

@section('content')
<div>
    <form id="orderform" action="{{route('orders.store')}}" method="post">
        @csrf
        <h2>Ingrese los datos</h2>
        <label for="userSelect">Seleccione un usuario</label>
            <select name="user_id" id="userSelect" required>
                <option value="">Seleccione</option>
                @foreach ($users as $user)
                    <option value="{{ $user->id }}">{{ $user->name }}</option>
                @endforeach
            </select>
        <table id="ordersTable" class="table mt-3">
            <thead>
                <tr>
                    <th>Selección</th>
                    <th>Producto</th>
                    <th>Cantidad</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($products as $index => $prouct)
                    <tr>
                        <td><
                            <input type="checkbox" name="products[{{$prouct->id}}][selected]" value="1">
                            <input type="hidden" name="products[{{$prouct->id}}][id]" value="{{$prouct->id}}">>
                        </td>
                        <td>{{ $prouct->name }}</td>
                        <td><input type="number" name="products[{{$prouct->id}}][quantity]" id="quantity" min="1"></td>                            
                    </tr>
                @endforeach
            </tbody>
        </table>
        <button type="submit" class="btn btn-success">Guardar producto</button>
        <a href="{{route('orders.index')}}" class="btn btn-secondary">Cancelar</a>
    </form>
</div>
@endsection