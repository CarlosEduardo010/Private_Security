<?php

namespace App\Http\Controllers\Eventos_Calendario;
use App\Http\Controllers\Controller;
use App\Models\Calendario\calendario;
use App\Models\Calendario\evento;
use App\Models\Pagos_Sitios\pago_sitio;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Schema;

class EventoController extends Controller
{
    /**
     * Obtener eventos en formato JSON para FullCalendar.
     */
    public function getEventos(Request $request)
    {
        try {
            $start = Carbon::parse($request->start);
            $end = Carbon::parse($request->end);

            // 1. Obtener eventos normales (manuales)
            $eventosQuery = evento::where(function ($query) {
                $query->whereHas('calendario', function ($q) {
                    $q->where('user_id', Auth::id());
                });

                if (Schema::hasColumn('eventos', 'es_publico')) {
                    $query->orWhere('es_publico', true);
                }
            })
            ->where('fecha_inicio', '>=', $start)
            ->where('fecha_inicio', '<=', $end)
            ->get();

            // Transformar eventos manuales al formato de FullCalendar
            $formatoEventos = $eventosQuery->map(function ($ev) {
                return [
                    'id' => 'ev_' . $ev->id,
                    'title' => $ev->titulo,
                    'start' => $ev->fecha_inicio->toIso8601String(),
                    'end' => $ev->fecha_fin ? $ev->fecha_fin->toIso8601String() : null,
                    'backgroundColor' => $ev->color_etiqueta,
                    'extendedProps' => [
                        'etiqueta' => $ev->etiqueta,
                        'tipo' => 'manual'
                    ],
                ];
            })->toArray();

            // 2. Obtener deudas (cargos automáticos de renta)
            $deudas = pago_sitio::with(['asignacion.area'])
                ->whereHas('asignacion', function($q) {
                    $q->where('inquilino_id', Auth::id());
                })
                ->where('pagado', false)
                ->get();

            foreach ($deudas as $pago) {
                // Generamos la fecha del evento (ej: día 5 del mes correspondiente)
               $fechaCobro = Carbon::create($pago->anio_correspondiente, $pago->mes_correspondiente, $pago->asignacion->dia_pago_vencimiento ?? 5);
               $diaVencimiento = $pago->asignacion->dia_pago_vencimiento ?? 5;

                $formatoEventos[] = [
                    'id' => 'pago_' . $pago->id,
                    'title' => 'PAGO PENDIENTE: ' . $pago->asignacion->area->nombre,
                    'start' => $fechaCobro->format('Y-m-d\TH:i:s'),                    'backgroundColor' => '#3b82f6', // Azul sólido para cobros
                    'allDay' => true,
                    'extendedProps' => [
                        'tipo' => 'pago',
                        'monto' => $pago->monto_pagado,
                        'mes' => $pago->mes_correspondiente
                    ]
                ];
            }

            return response()->json($formatoEventos);

        } catch (\Exception $e) {
            Log::error("Error en getEventos: " . $e->getMessage());
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }

    /**
     * Guardar nuevo evento/reserva/aviso.
     */
    public function store(Request $request)
    {
        try {
            $user = Auth::user();

            // Validar datos requeridos
            $request->validate([
                'titulo' => 'required|string|max:255',
                'fecha_inicio' => 'required|date',
                'fecha_fin' => 'nullable|date|after_or_equal:fecha_inicio',
                'etiqueta' => 'required|string',
                'ubicacion' => 'nullable|string',
                'descripcion' => 'nullable|string',
                'color_etiqueta' => 'nullable|string',
                'es_publico' => 'nullable|boolean',
                'es_dia_completo' => 'nullable|boolean',
            ]);

            // 1. Validar permisos según etiqueta
            if (in_array($request->etiqueta, ['mantenimiento', 'pago'], true)) {
                if (!in_array($user->role->nombre, ['Super_admin', 'Administrador_Seguridad'], true)) {
                    return response()->json(['error' => 'No autorizado para avisos generales'], 403);
                }
            }

            // 2. Si es reservación, validar que no haya choques
            if ($request->etiqueta === 'reserva') {
                $choque = evento::where('ubicacion', $request->ubicacion)
                    ->whereBetween('fecha_inicio', [$request->fecha_inicio, $request->fecha_fin])
                    ->orWhereBetween('fecha_fin', [$request->fecha_inicio, $request->fecha_fin])
                    ->exists();

                if ($choque) {
                    return response()->json(['error' => 'El área ya está ocupada en ese horario'], 422);
                }
            }

            // 3. Obtener o crear calendario primario
            $calendarioPrimario = calendario::where('user_id', $user->id)
                ->where('es_primario', true)
                ->first();

            if (!$calendarioPrimario) {
                return response()->json(['error' => 'No se encontró calendario del usuario'], 422);
            }

            // 4. Crear el evento
            $evento = evento::create([
                'calendario_id' => $calendarioPrimario->id,
                'titulo' => $request->titulo,
                'descripcion' => $request->descripcion,
                'fecha_inicio' => $request->fecha_inicio,
                'fecha_fin' => $request->fecha_fin,
                'es_dia_completo' => filter_var($request->es_dia_completo ?? false, FILTER_VALIDATE_BOOLEAN),
                'etiqueta' => $request->etiqueta,
                'ubicacion' => $request->ubicacion,
                'color_etiqueta' => $request->color_etiqueta ?? '#4f46e5',
                'es_publico' => filter_var($request->es_publico ?? false, FILTER_VALIDATE_BOOLEAN),
            ]);

            return response()->json(['success' => 'Evento creado correctamente', 'evento' => $evento], 201);

        } catch (\Exception $e) {
            Log::error('Error en store eventos: ' . $e->getMessage() . ' - ' . $e->getFile() . ':' . $e->getLine());
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }

    public function destroy(evento $evento)
    {
        // Solo el dueno o un admin puede borrar.
        if ($evento->calendario->user_id !== Auth::id() && Auth::user()->role->nombre !== 'Super_admin') {
            return response()->json(['error' => 'No autorizado'], 403);
        }

        $evento->delete();

        return response()->json(['success' => true]);
    }
}
