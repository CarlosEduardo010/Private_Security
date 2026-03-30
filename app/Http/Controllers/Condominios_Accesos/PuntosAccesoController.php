<?php

namespace App\Http\Controllers\Condominios_Accesos;

use App\Http\Controllers\Controller;
use App\Models\Condominios_Accesos\puntos_acceso;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use App\Models\Condominios_Accesos\asignaciones_turno;
use App\Models\Condominios_Accesos\turnos;
use App\Models\User;



class PuntosAccesoController extends Controller
{
    
    public function storePunto(Request $request)
    {
        // Solo el Administrador de Seguridad debería crear puntos de acceso
        $validated = $request->validate([
            'nombre' => 'required|string|max:255',
            'tipo' => 'required|in:PEATONAL,VEHICULAR,MIXTO',
            'ubicacion_desc' => 'nullable|string',
        ]);

        $punto = puntos_acceso::create([
            'nombre' => $validated['nombre'],
            'tipo' => $validated['tipo'],
            'ubicacion_desc' => $validated['ubicacion_desc'],
            'activo' => $request->has('activo'),
            'sitio_id' => null, 
        ]);

        return redirect()->back()->with('success', 'Punto de acceso registrado con éxito.');
    }

public function index(Request $request)
{
    $puntos = puntos_acceso::paginate(10);

    return view('control_accesos.index', compact('puntos'));
}

// Modificamos la función para que reciba el ID como parámetro
private function establecerContextoOperativo($userId)
{
    
    $asignacion = DB::table('asignaciones_turno')
        ->where('user_id', $userId)
        ->where('fecha', now()->format('Y-m-d'))
        ->first();

    if ($asignacion) {
        session([
            'punto_acceso_id' => $asignacion->punto_acceso_id,
            'rol_operativo'   => $asignacion->rol_operativo
        ]);
    } else {
        session()->forget(['punto_acceso_id', 'rol_operativo']);
    }
}
public function storeAsignacion(Request $request)
{
    // 1. Validar los datos
    $validated = $request->validate([
        'user_id'           => 'required|exists:users,id',
        'turno_id'          => 'required|exists:turnos,id',
        'punto_acceso_id'   => 'required|exists:puntos_accesos,id',
        'fecha'             => 'required|date',
        'rol_operativo'     => 'required|string|in:Guardia,Supervisor',
    ]);

    try {
        // 2. Intentar crear la asignación
        // Nota: Si ya existe el registro (user+fecha+turno), 
        // fallará por el Unique Constraint que pusimos en la migración.
        DB::table('asignaciones_turno')->insert([
            'turno_id'        => $validated['turno_id'],
            'user_id'         => $validated['user_id'],
            'punto_acceso_id' => $validated['punto_acceso_id'],
            'fecha'           => $validated['fecha'],
            'rol_operativo'   => $validated['rol_operativo'],
            'created_at'      => now(),
            'updated_at'      => now(),
        ]);

        return redirect()->back()->with('success', 'Guardia asignado correctamente.');

    } catch (\Illuminate\Database\QueryException $e) {
        // 3. Capturar el error de la llave única (Duplicate entry)
        if ($e->getCode() == 23000) {
            return redirect()->back()->withErrors(['error' => 'Este guardia ya tiene un turno asignado para esa fecha y horario.']);
        }
        
        throw $e; // Si es otro error, lanzarlo
    }
}

public function toggleStatus($id)
{
    $punto = puntos_acceso::findOrFail($id);
    
    // Invertimos el estatus actual
    $punto->activo = !$punto->activo;
    $punto->save();

    $mensaje = $punto->activo ? 'Punto de acceso habilitado.' : 'Punto de acceso puesto fuera de servicio.';

    return back()->with('success', $mensaje);
}
}
