@extends('layouts.admin')

@section('content')
<div class="card mt-4">
    <div class="card-header d-flex justify-content-between align-items-center">
        <h4>Productos</h4>
        <a href="{{route('products.create')}}" class="btn btn-primary">Nuevo Producto</a>
    </div>
    <div class="card-body">
        <table id="productTable" class="table table-bordered">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Nombre</th>
                    <th>Precio</th>
                    <th>Acciones</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($products as $product)
                    <tr>
                        <td>{{ $product->id }}</td>
                        <td>{{ $product->name }}</td>
                        <td>${{ number_format($product->price, 2) }}</td>
                        <td>
                            <a href="{{ route('products.edit', $product->id) }}" class="btn btn-warning btn-sm">Editar</a>
                            <form action="{{ route('products.destroy', $product->id) }}" method="POST" class="d-inline" onsubmit="return confirm('¿Seguro que deseaa eliminar este producto');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-danger btn-sm">Eliminar</button>
                            </form>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
<div class="card mt-4">
    <div class="card-header">
        <h4>Reportes de Productos</h4>
    </div>
    <div class="card-body">
        <!-- Formulario para filtrar por rango de precios -->
        <form action="{{ route('products.report') }}" method="GET" id="reportForm">
            <div class="form-group">
                <label for="price_min">Precio Mínimo:</label>
                <input type="number" step="0.01" name="price_min" id="price_min" class="form-control" placeholder="Ej. 10.00">
            </div>
            <div class="form-group mt-3">
                <label for="price_max">Precio Máximo:</label>
                <input type="number" step="0.01" name="price_max" id="price_max" class="form-control" placeholder="Ej. 100.00">
            </div>
            <div class="mt-3">
                <!-- Botones para generar el reporte -->
                <button type="submit" name="reportType" value="pdf" class="btn btn-danger">Generar PDF</button>
                <button type="submit" name="reportType" value="csv" class="btn btn-success">Generar CSV</button>
            </div>
        </form>
    </div>
</div>

<script>
        document.addEventListener("DOMContentLoaded", function() {
            new simpleDatatables.DataTable("#productTable");
        });
</script>
@endsection