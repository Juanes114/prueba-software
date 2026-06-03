@extends('layouts.admin')

@section('content')
<div class="card mt-4">
    <div class="card-header">
        <h4>Crear Nuevo Usuario</h4>
    </div>
    <div class="card-body">
        <form id="userForm" action="{{ route('users.store') }}" method="POST">
            @csrf
            
            <div class="mb-3">
                <label for="userName" class="form-label">Nombre</label>
                <input type="text" id="userName" name="name" class="form-control" required>
            </div>

            <div class="mb-3">
                <label for="userEmail" class="form-label">Correo Electrónico</label>
                <input type="email" id="userEmail" name="email" class="form-control" required>
            </div>

            <div class="mb-3">
                <label for="userPassword" class="form-label">Contraseña</label>
                <input type="password" id="userPassword" name="password" class="form-control" required>
            </div>

            <div class="mb-3">
                <label for="userConfirmPassword" class="form-label">Confirmar Contraseña</label>
                <input type="password" id="userConfirmPassword" name="password_confirmation" class="form-control" required>
            </div>

            <div class="mb-3">
                <label for="role_id" class="form-label">Rol</label>
                <select name="role_id" class="form-control" required>
                    <option value="" disabled selected>Seleccione un rol</option>
                    @foreach($roles as $role)
                        <option value="{{ $role->id }}">{{ $role->name }}</option>
                    @endforeach
                </select>
            </div>

            <button type="submit" class="btn btn-success">Guardar Usuario</button>
            <a href="{{ route('users.index') }}" class="btn btn-secondary">Cancelar</a>
        </form>
    </div>
</div>
@endsection