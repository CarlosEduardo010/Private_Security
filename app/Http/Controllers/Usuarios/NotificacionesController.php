<?php

namespace App\Http\Controllers\Usuarios;

use App\Models\Usuarios\notificaciones;
use App\Models\User;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Auth;
use App\Models\Calendario\evento;
use App\Models\Calendario\calendario;
use Carbon\Carbon;


class NotificacionesController extends Controller
{
    public static function enviarAlerta($userId, $incidente) 
    {
        return notificaciones::create([
            'user_id'   => $userId,
            'titulo'    => ' Intento de Acceso: Lista Negra',
            'mensaje'   => 'El sujeto con folio ' . $incidente->folio . ' intentó ingresar.',
            'data_json' => [
                'folio'          => $incidente->folio,
                'punto_acceso'   => $incidente->punto_acceso ?? 'No especificado',
                'link_incidente' => route('incidentes.show', $incidente->id)
            ],
            'leida_at'  => null
        ]);
    }

    public function marcarComoLeida($id)
        {
            $notificacion = notificaciones::where('user_id', Auth::id())->findOrFail($id);
            $notificacion->update(['leida_at' => now()]);

            // Redirigir al link que guardamos en el JSON
            return redirect($notificacion->data_json['link_incidente']);
        }

        public function leer($id)
    {
        $notificacion = notificaciones::where('user_id', Auth::id())->findOrFail($id);

        // Marcar como leída
        $notificacion->update(['leida_at' => now()]);

        return redirect()->back();
    }
    //evitar enviar la notificación a uno mismo
        public function enviarComunicado(Request $request)
{
    // 1. Debugging: Ver qué está llegando
    Log::info('Datos recibidos en comunicado:', $request->all());

    $request->validate([
        'titulo' => 'required|string|max:100',
        'mensaje' => 'required|string',
        'tipo_destino' => 'required',
        // Cambiamos required_if por una validación manual más segura abajo
    ]);

    try {
        $usuariosIds = [];
        $currentUserId = Auth::id();

        // 1. Destinatarios
        if ($request->tipo_destino === 'todos') {
            $usuariosIds = User::where('id', '!=', $currentUserId)->pluck('id');
        } elseif ($request->tipo_destino === 'rol') {
            $usuariosIds = User::where('rol_id', $request->rol_id)->where('id', '!=', $currentUserId)->pluck('id');
        } elseif ($request->tipo_destino === 'individual') {
            $usuariosIds = [$request->user_id];
        }

        // 2. Crear Notificaciones
        foreach ($usuariosIds as $id) {
            notificaciones::create([
                'user_id'   => $id,
                'titulo'    => $request->titulo,
                'mensaje'   => $request->mensaje,
                'data_json' => ['tipo' => 'comunicado_directo', 'enviado_por' => Auth::user()->name],
                'leida_at'  => null
            ]);
        }

        // 3. Crear Evento (Validación manual)
        if ($request->has('agendar_evento')) {
            if (!$request->fecha_inicio_evento) {
                return back()->withErrors(['fecha_inicio_evento' => 'La fecha de inicio es obligatoria para el calendario']);
            }

            // IMPORTANTE: Asegúrate que el Admin tenga un calendario
            $calendario = calendario::firstOrCreate(
                ['user_id' => $currentUserId, 'es_primario' => true],
                ['nombre' => 'Calendario Principal']
            );

            evento::create([
                'calendario_id' => $calendario->id,
                'titulo' => $request->titulo,
                'descripcion' => $request->mensaje,
                'fecha_inicio' => $request->fecha_inicio_evento,
                'fecha_fin' => $request->fecha_fin_evento,
                'etiqueta' => 'mantenimiento',
                'color_etiqueta' => '#ef4444',
                'es_publico' => true,
                'es_dia_completo' => false,
            ]);
        }

        return back()->with('success', 'Comunicado y evento procesados correctamente.');

    } catch (\Exception $e) {
        Log::error('Error al enviar comunicado: ' . $e->getMessage());
        return back()->withErrors(['error' => 'Error interno: ' . $e->getMessage()]);
    }
}
        public function indexComunicados()
        {
            $roles = \App\Models\Rol::all();
            $usuarios = User::orderBy('name')->get(); // Traer todos los usuarios para la lista
            
            return view('usuarios.comunicados', compact('roles', 'usuarios'));
        }

        
}
