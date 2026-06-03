@extends('layouts.admin')

@section('content')
    <div class="card mt-4">
        <div class="card-header">
            <h4>Editar Proveedor</h4>
        </div>
        <div class="card-body">
            <form id="providerForm" action="{{ route('providers.update', $provider->id) }}" method="post">
                @csrf
                @method('PUT')
                
                <div class="mb-3">
                    <label for="providerName" class="form-label">Nombre</label>
                    <input type="text" id="providerName" name="name" class="form-control" value="{{ $provider->name }}" required>
                </div>

                <div class="mb-3">
                    <label for="providerEmail" class="form-label">Correo Electrónico</label>
                    <input type="email" id="providerEmail" name="email" class="form-control" value="{{ $provider->email }}" required>
                </div>

                <div class="mb-3">
                    <label for="providerPhone" class="form-label">Teléfono</label>
                    <input type="text" id="providerPhone" name="phone" class="form-control" value="{{ $provider->phone }}" required>
                </div>

                <button type="submit" class="btn btn-success">Actualizar Proveedor</button>
                <a href="{{ route('providers.index') }}" class="btn btn-secondary">Cancelar</a>
            </form>
        </div>
    </div>
@endsection