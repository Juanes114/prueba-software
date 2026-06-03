@extends('layouts.admin')

@section('content')
<div class="card mt-4">
    <div class="card-header">
        <h4>Editar Usuario</h4>
    </div>
    <div class="card-body">
        <form id="userForm" action="{{ route('users.update', $user->id) }}" method="POST">
            @csrf
            @method('PUT')
            
            <div class="mb-3">
                <label for="userName" class="form-label">Nombre</label>
                <input type="text" id="userName" name="name" class="form-control" value="{{ $user->name }}" required>
            </div>

            <div class="mb-3">
                <label for="userEmail" class="form-label">Correo Electrónico</label>
                <input type="email" id="userEmail" name="email" class="form-control" value="{{ $user->email }}" required>
            </div>

            <div class="mb-3">
                <label for="userPassword" class="form-label">Nueva Contraseña (Opcional)</label>
                <input type="password" id="userPassword" name="password" class="form-control">
            </div>

            <div class="mb-3">
                <label for="userConfirmPassword" class="form-label">Confirmar Nueva Contraseña</label>
                <input type="password" id="userConfirmPassword" name="password_confirmation" class="form-control">
            </div>

            <div class="mb-3">
                <label for="role_id" class="form-label">Rol</label>
                <select name="role_id" class="form-control" required>
                    @foreach($roles as $role)
                        <option value="{{ $role->id }}" {{ $user->role_id == $role->id ? 'selected' : '' }}>{{ $role->name }}</option>
                    @endforeach
                </select>
            </div>

            <button type="submit" class="btn btn-success">Actualizar Usuario</button>
            <a href="{{ route('users.index') }}" class="btn btn-secondary">Cancelar</a>
        </form>
    </div>
</div>
@endsection