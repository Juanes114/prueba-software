@extends('layouts.admin')

@section('content')
<div class="card mt-4">
    <div class="card-header d-flex justify-content-between align-items-center">
        <h4>Lista de Insumos</h4>
        <a href="{{ route('supplies.create') }}" class="btn btn-primary">Nuevo insumo</a>
    </div>
    <div class="card-body">
        <table id="suppliesTable" class="table table-bordered">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Nombre</th>
                    <th>Precio</th>
                    <th>Acciones</th>
                </tr>
            </thead>
            <tbody>
                @foreach($supplies as $supply)
                <tr>
                    <td>{{ $supply->id }}</td>
                    <td>{{ $supply->name }}</td>
                    <td>{{ $supply->unit_price }}</td>
                    <td>
                        <a href="{{ route('supplies.edit', $supply->id) }}" class="btn btn-warning btn-sm">Editar</a>
                        <form action="{{ route('supplies.destroy', $supply->id) }}" method="POST" class="d-inline" onsubmit="return confirm('¿Seguro que deseas eliminar este insumo?');">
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
<script>
    document.addEventListener("DOMContentLoaded", function() {
        new simpleDatatables.DataTable("#suppliesTable");
    });
</script>
@endsection