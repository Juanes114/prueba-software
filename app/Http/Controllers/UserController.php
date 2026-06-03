<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;
use Barryvdh\DomPDF\Facade\Pdf;
use App\Models\Role;

class UserController extends Controller
{
    public function index()
    {
        $users = User::with('role')->get();
        return view('users.index', compact('users'));
    }

    public function create(Request $request)
    {
        $roles = Role::all();
        logger($request->all()); 
        return view('users.create', compact('roles'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|min:6',
            'role_id' => 'required|exists:roles,id',
        ]);
    
        User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password), // Encripta la contraseña
            'role_id' => $request->role_id,
        ]);
    
        return redirect()->route('users.index')->with('success', 'Usuario creado correctamente.');
    
    }

    public function show(User $user)
    {
        return view('users.show', compact('user'));
    }

    public function edit($id)
    {
        $user = User::findOrFail($id);
        $roles = Role::all(); // Obtener todos los roles disponibles
        return view('users.edit', compact('user', 'roles'));
    }

    public function update(Request $request, $id)
    {
        $user = User::findOrFail($id);

    $request->validate([
        'name' => 'required|string|max:255',
        'email' => 'required|email|unique:users,email,'.$id,
        'password' => 'nullable|min:6',
        'role_id' => 'required|exists:roles,id',
    ]);

    $user->name = $request->name;
    $user->email = $request->email;
    $user->role_id = $request->role_id;

    if ($request->filled('password')) {
        $user->password = bcrypt($request->password);
    }

    $user->save();

    return redirect()->route('users.index')->with('success', 'Usuario actualizado correctamente.');

    }

    public function destroy($id)
    {
        $user = User::findOrFail($id);
        $user->delete();
        return redirect()->route('users.index')->with('success', 'Usuario eliminado correctamente.');
    }

    public function report(Request $request)
{
    // Recupera el rol y el tipo de reporte (pdf o csv) enviados desde el formulario
    $role = $request->input('role', 'all'); // 'all' si se selecciona "Todos"
    $reportType = $request->input('reportType'); // Se espera "pdf" o "csv"

    // Filtrar los usuarios según el rol
    if ($role === 'all') {
        $users = User::with('role')->get();
    } else {
        $users = User::with('role')->whereHas('role', function ($query) use ($role) {
            $query->where('name', $role);
        })->get();
    }

    // Generar reporte según el tipo solicitado
    if ($reportType === 'pdf') {
        // Generar PDF usando Dompdf (asegúrate de tener instalado barryvdh/laravel-dompdf)
        $pdf = PDF::loadView('users.report_pdf', compact('users', 'role'));
        return $pdf->download('usuarios_report.pdf');
    } elseif ($reportType === 'csv') {
        // Generar CSV en línea
        $filename = 'usuarios_report.csv';
        $headers = [
            'Content-Type'        => 'text/csv',
            'Content-Disposition' => 'attachment; filename="'.$filename.'"',
        ];

        $callback = function() use ($users) {
            $handle = fopen('php://output', 'w');
            // Encabezado del CSV
            fputcsv($handle, ['ID', 'Nombre', 'Email', 'Rol']);
            // Datos
            foreach ($users as $user) {
                fputcsv($handle, [
                    $user->id,
                    $user->name,
                    $user->email,
                    $user->role->name
                ]);
            }
            fclose($handle);
        };

        return response()->stream($callback, 200, $headers);
    } else {
        return redirect()->back()->with('error', 'Tipo de reporte inválido.');
    }
}
}
