@extends('layouts.admin')

@section('content')
    <div class="card mt-4">
        <div class="card-header">
            <h4>{{$product->name}}</h4>
        </div>
        <div class="card-body">
            <form id="recipeForm" action="{{route('recipes.update', $recipe->id)}}" method="post">
                @csrf
                @method('PUT')
                <div class="card-body">
                    <table id="recipesTable" class="table table-bordered">
                        <thead>
                            <tr>
                                <th>Nombre</th>
                                <th>Cantidad</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($recipe_supplies as $recipe_supply)
                                <tr>
                                    <td>{{ $recipe_supply->supply->name }}</td>
                                    <td>
                                        <input type="number" name="recipe_supplies[{{ $recipe_supply->id }}][quantity]" min="1" value="{{ $recipe_supply->quantity }}">
                                        <input type="hidden" name="recipe_supplies[{{ $recipe_supply->id }}][id]" value="{{ $recipe_supply->id }}">
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
                
                    <button type="submit" class="btn btn-success">Actualizar producto</button>
                    <a href="{{route('recipes.index')}}"  class="btn btn-secondary">Cancelar</a>
                    
            </form>
        </div>

    </div>
@endsection
