<?php

namespace App\Http\Controllers\Condominios_Accesos;

use App\Http\Controllers\Controller;
use App\Models\Condominios_Accesos\reservaciones_areas;
use App\Models\Catalogos\catalogo_areas_destino;
use App\Models\Condominios_Accesos\puntos_acceso;
use App\Models\Pagos_Sitios\pago_sitio;
use App\Models\Pagos_Sitios\sitio_inquilino;
use App\Models\Pagos_Sitios\sitio_renta;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;

class ReservacionesAreasController extends Controller
{
    public function index(Request $request)
    {
        $reservaciones = reservaciones_areas::with(['area', 'puntoAcceso', 'usuario'])
            ->orderByDesc('fecha_apartada')
            ->paginate(10)
            ->withQueryString();

        $areasComunes = catalogo_areas_destino::where('tipo', 'AREA_COMUN')
            ->where('activo', true)
            ->with(['renta:id,area_destino_id,tipo'])
            ->orderBy('nombre')
            ->get();

        $puntosAcceso = puntos_acceso::where('activo', true)
            ->orderBy('nombre')
            ->get();

        return view('areas_comunes_reservaciones.index', compact('reservaciones', 'areasComunes', 'puntosAcceso'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'punto_acceso_id' => 'nullable|exists:puntos_accesos,id',
            'area_id' => [
                'required',
                Rule::exists('catalogo_areas_destino', 'id')
                    ->where('tipo', 'AREA_COMUN')
                    ->where('activo', true),
            ],
            'fecha_inicio' => 'required|date',
            'fecha_fin' => 'required|date',
            'estado' => 'required|in:PENDIENTE,ACTIVO,CERRADO',
        ]);

        $currentUserId = Auth::id();
        
        $asignacion = sitio_inquilino::where('inquilino_id', $currentUserId)
            ->where('activo', true)
            ->first();

        if (!$asignacion) {
            return response()->json(['message' => 'No tienes una propiedad asignada.'], 422);
        }

        // 2. Normalizar fechas
        $inicio = Carbon::parse($validated['fecha_inicio']);
        $fin = Carbon::parse($validated['fecha_fin']);
        $renta = sitio_renta::where('area_destino_id', $validated['area_id'])->first();

        if ($renta && $renta->tipo === 'dia') {
            $inicio = $inicio->copy()->startOfDay();
            $fin = $inicio->copy()->endOfDay();
        } elseif ($fin->lte($inicio)) {
            return response()->json(['message' => 'La fecha de fin debe ser posterior al inicio.'], 422);
        }

        // --- NUEVA LÓGICA: VERIFICAR DISPONIBILIDAD (Evitar traslapes) ---
        // Buscamos cualquier reservación activa que choque con el rango seleccionado
        $existeTraslape = reservaciones_areas::where('area_id', $validated['area_id'])
            ->whereIn('estado', ['PENDIENTE', 'ACTIVO'])
            ->where(function ($query) use ($inicio, $fin) {
                $query->where(function ($q) use ($inicio, $fin) {
                    $q->where('fecha_inicio', '<', $fin)
                    ->where('fecha_fin', '>', $inicio);
                });
            })->exists();

        if ($existeTraslape) {
            return response()->json([
                'message' => 'Lo sentimos, este horario ya se encuentra apartado por otro usuario.'
            ], 422);
        }
        // ---------------------------------------------------------------

        $validated['fecha_inicio'] = $inicio->toDateTimeString();
        $validated['fecha_fin'] = $fin->toDateTimeString();
        $validated['user_id'] = $currentUserId;
        $validated['fecha_apartada'] = $validated['fecha_inicio'];

        // 3. Crear la reservación
        $reservacion = reservaciones_areas::create($validated);

        // 4. LÓGICA DE PAGO
        if ($renta && $renta->costo > 0) {
            pago_sitio::create([
                'sitio_inquilino_id'    => $asignacion->id,
                'monto_pagado'          => $renta->costo,
                'mes_correspondiente'   => $inicio->month,
                'anio_correspondiente'  => $inicio->year,
                'pagado'                => false,
            ]);
        }

        return response()->json($reservacion->load(['area', 'puntoAcceso', 'usuario']), 201);
    }

    public function update(Request $request, $id)
    {
        $reservacion = reservaciones_areas::findOrFail($id);

        $validated = $request->validate([
            'punto_acceso_id' => 'nullable|exists:puntos_accesos,id',
            'user_id' => 'nullable|exists:users,id',
            'area_id' => [
                'nullable',
                Rule::exists('catalogo_areas_destino', 'id')
                    ->where('tipo', 'AREA_COMUN')
                    ->where('activo', true),
            ],
            'fecha_apartada' => 'nullable|date',
            'estado' => 'nullable|in:PENDIENTE,ACTIVO,CERRADO',
        ]);

        if (!array_key_exists('user_id', $validated)) {
            $validated['user_id'] = $reservacion->user_id ?? Auth::id();
        }

        $reservacion->update($validated);

        return response()->json($reservacion->load(['area', 'puntoAcceso', 'usuario']));
    }

    public function destroy($id)
    {
        $reservacion = reservaciones_areas::findOrFail($id);
        $reservacion->delete();

        return response()->json(['message' => 'Reservación eliminada.']);
    }

        public function getEventosPorArea($area_id)
    {
        $reservaciones = reservaciones_areas::where('area_id', $area_id)
            ->whereIn('estado', ['PENDIENTE', 'ACTIVO'])
            ->get();

        return response()->json($reservaciones->map(function ($r) {
            $inicio = Carbon::parse($r->fecha_inicio ?? $r->fecha_apartada);
            $fin = Carbon::parse($r->fecha_fin ?? $r->fecha_apartada);
            $esDiaCompleto = $inicio->diffInHours($fin) >= 12;

            if ($esDiaCompleto) {
                return [
                    'id' => $r->id,
                    'start' => $inicio->toDateString(),
                    // FullCalendar requiere end exclusivo para allDay
                    'end' => $inicio->copy()->addDay()->toDateString(),
                    'allDay' => true,
                    'title' => 'OCUPADO',
                    'display' => 'background',
                    'color' => '#c30000',
                ];
            }

            return [
                'id' => $r->id,
                'start' => $inicio->toIso8601String(),
                'end' => $fin->toIso8601String(),
                'allDay' => false,
                'title' => 'OCUPADO',
                'display' => 'block',
                'color' => '#c30000',
            ];
        }));
    }
}
