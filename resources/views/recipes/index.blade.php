@extends('layouts.admin')

@section('content')
<div class="card mt-4">
    <div class="card-header d-flex justify-content-between align-items-center">
        <h4>Recetas</h4>
        <a href="{{ route('recipes.create') }}" class="btn btn-primary">Nueva Receta</a>
    </div>
    <div class="card-body">
        <table id="recipesTable" class="table table-bordered">
            <thead >
                <tr>
                    <th>ID</th>
                    <th>Nombre</th>
                    <th>Acciones</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($recipes as $recipe)
                    <tr>
                        <td>{{ $recipe->id }}</td>
                        <td>{{ $recipe->product->name }}</td>
                        <td>
                            <a href="{{ route('recipes.edit', $recipe->id) }}" class="btn btn-warning btn-sm">Editar</a>
                            <form action="{{ route('recipes.destroy', $recipe->id) }}" method="POST" class="d-inline" onsubmit="return confirm('¿Seguro que deseas eliminar esta receta?');">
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
        new simpleDatatables.DataTable("#recipesTable");
    });
</script>
@endsection