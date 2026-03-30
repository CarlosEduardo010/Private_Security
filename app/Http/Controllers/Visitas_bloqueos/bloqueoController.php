<?php

namespace App\Http\Controllers\Visitas_bloqueos;
use App\Http\Controllers\Controller;
use App\Models\Visitas_bloqueos\bloqueo;
use Illuminate\Http\Request;

class bloqueoController extends Controller
{
    public function indexBloqueos()
        {
            $bloqueos = bloqueo::with('autorizador')
                ->orderBy('created_at', 'desc')
                ->paginate(10);

            return view('bloqueos.index', compact('bloqueos'));
        }

public function store(Request $request)
{
    $request->validate([
        'sujeto_tipo' => 'required',
        'identificador' => 'required|string|unique:bloqueos,identificador',
        'motivo' => 'required|string|min:15',
    ]);

    try {
        bloqueo::create([
            'sujeto_tipo' => $request->sujeto_tipo,
            'identificador' => strtoupper($request->identificador),
            'nombre_referencia' => $request->nombre_referencia,
            'motivo' => $request->motivo,
            'autorizado_por' => $request->user()->id, 
            'estatus' => 'ACTIVO'
        ]);

        return back()->with('success', 'Registro agregado a la lista negra correctamente.');
    } catch (\Exception $e) {
        // Esto te dirá exactamente qué falló a nivel base de datos
        return back()->withErrors(['db_error' => 'Error al guardar: ' . $e->getMessage()]);
    }
}
public function toggle($id)
{
    $bloqueo = bloqueo::findOrFail($id);

    // Lógica de intercambio de estatus
    $nuevoEstatus = ($bloqueo->estatus === 'ACTIVO') ? 'INACTIVO' : 'ACTIVO';
    
    $bloqueo->update([
        'estatus' => $nuevoEstatus
    ]);

    $mensaje = $nuevoEstatus === 'ACTIVO' ? 'Sujeto bloqueado nuevamente.' : 'Sujeto desbloqueado correctamente.';

    return back()->with('success', $mensaje);
}
}
