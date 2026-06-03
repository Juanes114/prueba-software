@extends('layouts.admin')

@section('content')
<div class="card mt-4">
    <div class="card-header">
        <h4>Crear Nuevo Producto</h4>
    </div>
    <div class="card-body">
        <form id="supplyForm" action="{{ route('supplies.store') }}" method="POST">
            @csrf
            <div class="mb-3">
                <label for="supplyName">Nombre:</label>
                <input type="text" id="supplyName" class="form-control" name="name" required>
            </div>
            <div class="mb-3">
                <label for="supplyDescription">Descripción:</label>
                <textarea class="form-control" id="supplyDescription" name="description" required></textarea>
            </div>
            <div class="mb-3">
                <label for="supplyUnitPrice">Precio Unitario:</label>
                <input type="number" id="supplyUnitPrice" step="0.1" class="form-control" name="unit_price" required>
            </div>
            <button type="submit" class="btn btn-primary">Guardar Producto</button>
            <a href="{{ route('supplies.index') }}" class="btn btn-secondary">Cancelar</a>
        </form>
    </div>
</div>
@endsection