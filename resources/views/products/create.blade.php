@extends('layouts.admin')

@section('content')
<div class="card mt-4">
    <div class="card-header">
        <h4>Crear Nuevo Producto</h4>
    </div>
    <div class="card-body">
        <form id="productForm" action="{{route('products.store')}}" method="post">
            @csrf
            <div class="mb-3">
                <label for="productName" class="form-label">Nombre</label>
                <input type="text" id="productName" name="name" class="form-control" required>
            </div>

            <div class="mb-3">
                <label for="productDescription" class="form-label">Descripción</label>
                <textarea id="productDescription" name="description" class="form-control"></textarea>
            </div>
        
            <div class="mb-3">
                <label for="productPrice" class="form-label" required>Precio</label>
                <input type="number" id="productPrice" name="price" class="form-control">
            </div>
        
            <button type="submit" class="btn btn-success">Guardar Producto</button>
            <a href="{{ route('products.index') }}" class="btn btn-secondary">Cancelar</a>
        </form>
    </div>
</div>
@endsection