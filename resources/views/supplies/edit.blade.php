@extends('layouts.admin')

@section('content')
<div class="card mt-4">
    <div class="card-header">
        <h4>Editar Insumo</h4>
    </div>
    <div class="card-body">
        <form id="supplyForm" action="{{ route('supplies.update', $supply->id) }}" method="post">
            @csrf
            @method('PUT')
            
            <div class="mb-3">
                <label for="supplyName" class="form-label">Nombre</label>
                <input type="text" id="supplyName" name="name" class="form-control" value="{{ $supply->name }}" required>
            </div>

            <div class="mb-3">
                <label for="supplyDescription" class="form-label">Descripción</label>
                <textarea class="form-control" id="supplyDescription" name="description" required>{{ $supply->description }}</textarea>
            </div>

            <div class="mb-3">
                <label for="supplyUnitPrice" class="form-label">Precio</label>
                <input type="number" id="supplyUnitPrice" name="unit_price" class="form-control" value="{{ $supply->unit_price }}" required>
            </div>

            <button type="submit" class="btn btn-success">Actualizar Insumo</button>
            <a href="{{ route('supplies.index') }}" class="btn btn-secondary">Cancelar</a>
        </form>
    </div>
</div>
@endsection