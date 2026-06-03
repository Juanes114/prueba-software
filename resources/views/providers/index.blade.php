@extends('layouts.admin')

@section('content')
<div class="card mt-4">
    <div class="card-header d-flex justify-content-between align-items-center">
        <h1>Proveedores</h1>
        <a href="{{ route('providers.create') }}" class="btn btn-primary">Nuevo proveedor</a>
    </div>
    <div class="card-body">
        <table id="providersTable" class="table table-bordered">
            <thead>
                <tr>
                    <th>Nombre</th>
                    <th>Correo electrónico</th>
                    <th>Contacto</th>
                    <th>Acciones</th>
                </tr>
            </thead>
            <tbody>
                @foreach($providers as $provider)
                    <tr>
                        <td>{{ $provider->name }}</td>
                        <td>{{ $provider->email }}</td>
                        <td>{{ $provider->phone }}</td>
                        <td>
                            <a href="{{ route('providers.edit', $provider->id) }}" class="btn btn-warning btn-sm">Editar</a>
                            <form action="{{ route('providers.destroy', $provider->id) }}" method="POST" class="d-inline" onsubmit="return confirm('¿Seguro que deseas eliminar este proveedor?');">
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
            new simpleDatatables.DataTable("#providersTable");
        });
</script>
@endsection