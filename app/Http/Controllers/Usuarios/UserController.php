<?php

namespace App\Http\Controllers\Usuarios;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Rol;
use App\Models\User;
use Illuminate\View\View;
use Illuminate\Support\Facades\Hash;

class UserController extends Controller
{
    public function index(): View
    {
        // Traemos los usuarios cargando su relación con el modelo Rol
        $users = User::with('role')->paginate(10);

    return view('usuarios.index', compact('users'));
    }

    public function create()
{
    $roles = Rol::all();
    return view('usuarios.create', compact('roles'));
}
    public function store(Request $request)
{
    $request->validate([
        'name' => 'required|string|max:255',
        'email' => 'required|string|email|max:255|unique:users',
        'password' => 'required|string|min:8',
        'rol_id' => 'required|exists:roles,id',
    ]);

    User::create([
        'name' => $request->name,
        'email' => $request->email,
        'password' => Hash::make($request->password),
        'rol_id' => $request->rol_id,
        'telefono' => $request->telefono,
        'activo' => true,
    ]);

    return redirect()->route('usuarios.index')->with('status', 'Usuario creado con éxito');
}

    public function toggleStatus(User $user)
    {
        $user->activo = !$user->activo;
        $user->save();

        return response()->json([
            'success' => true,
            'activo' => $user->activo,
            'message' => $user->activo ? 'Usuario habilitado' : 'Usuario deshabilitado'
        ]);
    }
}
