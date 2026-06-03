@extends('layouts.admin')

@section('content')
<div class="card mt-4">
    <div class="card-header">
        <h4>Editar Producto</h4>
    </div>
    <div class="card-body">
        <form id="productForm" action="{{route('products.update', $product->id)}}" method="post">
            @csrf
            @method('PUT')
            <div class="mb-3">
                <label for="productName" class="form-label">Nombre</label>
                <input type="text" id="productName" name="name" class="form-control" value="{{$product->name}}">
            </div>

            <div class="mb-3">
                <label for="productPrice" class="form-label">Precio</label>
                <input type="number" id="productPrice" name="price" class="form-control" value="{{$product->price}}">
            </div>

            <div class="mb-3">
                <label for="productDescription" class="form-label">Descripcion</label>
                <textarea id="productDescription" name="description" class="form-control">{{ $product->description }}</textarea>
            </div>            

            <button type="submit" class="btn btn-success">Guardar producto</button>
            <a href="{{route('products.index')}}" class="btn btn-secondary">Cancelar</a>
        </form>
    </div>
</div>
@endsection