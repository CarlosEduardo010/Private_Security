<?php

namespace App\Http\Controllers\Usuarios;
use App\Http\Controllers\Controller;
use App\Models\Condominios_Accesos\turnos;
use App\Models\Condominios_Accesos\asignaciones_turno;
use App\Models\User;
use App\Models\Condominios_Accesos\puntos_acceso;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;

class TurnoController extends Controller
{
    
    // Vista para que el Admin asigne personal
    public function indexAsignaciones() {
    // Cargamos asignaciones con sus nombres reales (Join o With)
    $asignaciones = DB::table('asignaciones_turno')
        ->join('users', 'asignaciones_turno.user_id', '=', 'users.id')
        ->join('turnos', 'asignaciones_turno.turno_id', '=', 'turnos.id')
        ->join('puntos_accesos', 'asignaciones_turno.punto_acceso_id', '=', 'puntos_accesos.id')
        ->select('asignaciones_turno.*', 'users.name as usuario', 'turnos.nombre as turno', 'puntos_accesos.nombre as punto')
        ->paginate(10);

    $turnos = turnos::where('activo', true)->get();
    $puntos = puntos_acceso::where('activo', true)->get();
    
    // Solo usuarios que sean guardias
    $usuarios = User::whereHas('role', function ($q) {
        $q->where('nombre', 'Guardia_de_Acceso');
    })->get();

    return view('asignacion_turnos.index', compact('asignaciones', 'turnos', 'usuarios', 'puntos'));
}

    public function storeAsignacion(Request $request) {
        $validated = $request->validate([
            'user_id' => 'required|exists:users,id',
            'turno_id' => 'required|exists:turnos,id',
            'punto_acceso_id' => 'required|exists:puntos_accesos,id',
            'fecha' => 'required|date',
            'rol_operativo' => 'required|in:Guardia,Supervisor'
        ]);

        asignaciones_turno::create($validated);

        return back()->with('success', 'Personal asignado correctamente al turno.');
    }

}
