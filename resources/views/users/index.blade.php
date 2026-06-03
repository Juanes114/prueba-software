@extends('layouts.admin')

@section('content')
<div class="card mt-4">
    <div class="card-header d-flex justify-content-between align-items-center">
        <h4>Lista de Usuarios</h4>
        <a href="{{ route('users.create') }}" class="btn btn-primary">Nuevo usuario</a>
    </div>
    <div class="card-body">
        <table id="usersTable" class="table table-bordered">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Nombre</th>
                    <th>Email</th>
                    <th>Rol</th>
                    <th>Acciones</th>
                </tr>
            </thead>
            <tbody>
                @foreach($users as $user)
                <tr>
                    <td>{{ $user->id }}</td>
                    <td>{{ $user->name }}</td>
                    <td>{{ $user->email }}</td>
                    <td>{{ $user->role->name }}</td>
                    <td>
                        <a href="{{ route('users.edit', $user->id) }}" class="btn btn-warning btn-sm">Editar</a>
                        <form action="{{ route('users.destroy', $user->id) }}" method="POST" class="d-inline" onsubmit="return confirm('¿Seguro que deseas eliminar este usuario?');">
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

<div class="card mt-4">
    <div class="card-header">
        <h4>Reportes</h4>
    </div>
    <div class="card-body">
        <form action="{{ route('users.report') }}" method="GET" id="reportForm">
            <div class="form-group">
                <label for="role">Filtrar por rol:</label>
                <select name="role" id="role" class="form-control">
                    <option value="all">Todos</option>
                    <option value="Admin">Admin</option>
                    <option value="Users">Users</option>
                    <option value="Employee">Employee</option>
                </select>
            </div>
            <div class="mt-3">
                <button type="submit" name="reportType" value="pdf" class="btn btn-danger">Generar PDF</button>
                <button type="submit" name="reportType" value="csv" class="btn btn-success">Generar CSV</button>
            </div>
        </form>
    </div>
</div>

<script>
    document.addEventListener("DOMContentLoaded", function() {
        new simpleDatatables.DataTable("#usersTable");
    });
</script>
@endsection