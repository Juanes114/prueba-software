@extends('layouts.admin')

@section('content')
<div class="card mt-4">
    <div class="card-header">
        <h4>Crear Nueva Receta</h4>
    </div>
    <form id="recipeForm" action="{{route('recipes.store')}}" method="post">
        @csrf
        <div class="mb-3">
            <label for="productSelect">Seleccione un producto</label>
            <select name="product_id" id="productSelect" required>
                <option value="">Seleccione</option>
                @foreach ($products as $product)
                    <option value="{{ $product->id }}">{{ $product->name }}</option>
                @endforeach
            </select>
        </div>
        <div>
            <table id="recipesTable" class="table table-bordered">
                <thead>
                    <tr>
                        <th>Selecion</th>
                        <th>Nombre</th>
                        <th>Cantidad</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($supplies as $index => $supply)
                        <tr>
                            <td><
                                <input type="checkbox" name="supplies[{{$supply->id}}][selected]" value="1" id="supplyCheckbox_{{ $supply->id }}">
                                <input type="hidden" name="supplies[{{$supply->id}}][id]" value="{{$supply->id}}">>
                            </td>
                            <td>{{ $supply->name }}</td>
                            <td><input type="number" name="supplies[{{$supply->id}}][quantity]" id="supplyQuantity_{{ $supply->id }}" min="1"></td>                            
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        
        <button type="submit" class="btn btn-success">Guardar producto</button>
        <a href="{{ route('recipes.index') }}" class="btn btn-secondary">Cancelar</a>
    </form>
</div>
@endsection