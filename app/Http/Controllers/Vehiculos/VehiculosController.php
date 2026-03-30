<?php

namespace App\Http\Controllers\Vehiculos;

use Illuminate\Http\Request;
use App\Models\Usuarios\persona;
use App\Models\Vehiculos\accesos_vehiculares;
use App\Models\Vehiculos\vehiculos;
use App\Models\Catalogos\catalogo_empresas;
use App\Models\Catalogos\catalogo_areas_destino;
use App\Models\Visitas_bloqueos\bloqueo;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\DB;


class VehiculosController extends Controller
{
    public function index(Request $request)
    {
        $query = accesos_vehiculares::with(['vehiculo', 'conductor.empresa', 'areaDestino', 'puntoAcceso']);

        if ($request->filled('placa')) {
            $placa = strtoupper($request->placa);
            $query->whereHas('vehiculo', function ($q) use ($placa) {
                $q->where('placa', 'like', "%{$placa}%");
            });
        }

        if ($request->filled('conductor')) {
            $term = $request->conductor;
            $query->whereHas('conductor', function ($q) use ($term) {
                $q->where('nombre', 'like', "%{$term}%")
                  ->orWhere('apellidos', 'like', "%{$term}%");
            });
        }

        if ($request->filled('identificacion')) {
            $folio = $request->identificacion;
            $query->whereHas('conductor', function ($q) use ($folio) {
                $q->where('identificacion_folio', 'like', "%{$folio}%");
            });
        }

        if ($request->filled('empresa_id')) {
            $empresaId = $request->empresa_id;
            $query->whereHas('conductor', function ($q) use ($empresaId) {
                $q->where('empresa_id', $empresaId);
            });
        }

        if ($request->filled('area_destino_id')) {
            $query->where('area_destino_id', $request->area_destino_id);
        }

        if ($request->filled('desde')) {
            $query->whereDate('fecha_hora_entrada', '>=', $request->desde);
        }

        if ($request->filled('hasta')) {
            $query->whereDate('fecha_hora_entrada', '<=', $request->hasta);
        }

        $accesos = $query->orderByDesc('fecha_hora_entrada')
            ->paginate(10)
            ->withQueryString();

        $empresas = catalogo_empresas::where('activo', true)->get();
        $areas = catalogo_areas_destino::where('activo', true)->get();

        return view('accesos_vehiculares.index', compact('accesos', 'empresas', 'areas'));
    }

    public function store(Request $request)
    {
        // 1. Validar datos (Placa, Conductor, Destino)
        $validated = $request->validateWithBag('vehiculo', [
            'placa' => 'required|string',
            'conductor_nombre' => 'required|string',
            'identificacion_folio' => 'required|string',
            'motivo_id' => 'required',
            'area_destino_id' => 'required',
            'tipo_identificacion_id' => 'nullable|integer',
            'punto_acceso_id' => 'required|integer',
        ]);

        $placaNormalizada = strtoupper(trim((string) $request->placa));
        $folioNormalizado = strtoupper(trim((string) $request->identificacion_folio));

        $bloqueoPlaca = bloqueo::where('identificador', $placaNormalizada)
            ->where('estatus', 'ACTIVO')
            ->first();

        if ($bloqueoPlaca) {
            $mensaje = 'Acceso denegado: la placa esta en lista negra. Motivo: ' . $bloqueoPlaca->motivo;
            if ($request->expectsJson()) {
                return response()->json(['success' => false, 'message' => $mensaje], 403);
            }

            return redirect()->back()->withErrors(['error' => $mensaje], 'vehiculo')->withInput();
        }

        $bloqueoConductor = bloqueo::where('identificador', $folioNormalizado)
            ->where('estatus', 'ACTIVO')
            ->first();

        if ($bloqueoConductor) {
            $mensaje = 'Acceso denegado: el conductor esta en lista negra. Motivo: ' . $bloqueoConductor->motivo;
            if ($request->expectsJson()) {
                return response()->json(['success' => false, 'message' => $mensaje], 403);
            }

            return redirect()->back()->withErrors(['error' => $mensaje], 'vehiculo')->withInput();
        }

        try {
            // 2. Buscar o Crear el Vehiculo (RF-14: Registro por placa)
            $vehiculo = vehiculos::updateOrCreate(
                ['placa' => strtoupper($request->placa)],
                [
                    'marca' => $request->marca ?? '',
                    'modelo' => $request->modelo ?? '',
                    'color' => $request->color ?? '',
                    'empresa_id' => $request->empresa_id,
                    'activo' => true
                ]
            );
            Log::info('Vehiculo creado/actualizado:', ['id' => $vehiculo->id, 'placa' => $vehiculo->placa]);

            // 2.1 Validacion: no permitir otro acceso si el vehiculo ya esta dentro
            $vehiculoEnSitio = accesos_vehiculares::where('vehiculo_id', $vehiculo->id)
                ->where('status', 'ACTIVA')
                ->whereNull('fecha_hora_salida')
                ->exists();

            if ($vehiculoEnSitio) {
                if ($request->expectsJson()) {
                    return response()->json([
                        'success' => false,
                        'message' => 'Este vehiculo ya tiene un acceso activo en sitio. Registra su salida antes de crear uno nuevo.'
                    ], 409);
                }

                return redirect()
                    ->back()
                    ->withErrors(['error' => 'Este vehiculo ya tiene un acceso activo en sitio. Registra su salida antes de crear uno nuevo.'], 'vehiculo')
                    ->withInput();
            }

            // 3. Buscar o Crear el Conductor (Persona)
            $conductor = persona::updateOrCreate(
                ['identificacion_folio' => $request->identificacion_folio],
                [
                    'nombre' => $request->conductor_nombre,
                    'apellidos' => $request->conductor_apellidos ?? '',
                    'tipo_identificacion_id' => $request->tipo_identificacion_id,
                    'empresa_id' => $request->empresa_id,
                    'activo' => true
                ]
            );
            Log::info('Conductor creado/actualizado:', ['id' => $conductor->id, 'nombre' => $conductor->nombre]);

            // 3.1 Validacion: no permitir otro acceso si el conductor ya esta dentro
            $conductorEnSitio = accesos_vehiculares::where('conductor_persona_id', $conductor->id)
                ->where('status', 'ACTIVA')
                ->whereNull('fecha_hora_salida')
                ->exists();

            if ($conductorEnSitio) {
                if ($request->expectsJson()) {
                    return response()->json([
                        'success' => false,
                        'message' => 'Este conductor ya tiene un acceso activo en sitio. Registra su salida antes de crear uno nuevo.'
                    ], 409);
                }

                return redirect()
                    ->back()
                    ->withErrors(['error' => 'Este conductor ya tiene un acceso activo en sitio. Registra su salida antes de crear uno nuevo.'], 'vehiculo')
                    ->withInput();
            }

            // 4. Crear el Acceso Vehicular
            Log::info('Intentando crear acceso vehicular con datos:', [
                'folio' => 'V-VEH-' . now()->format('ymd') . '-' . strtoupper(substr(uniqid(), -3)),
                'vehiculo_id' => $vehiculo->id,
                'conductor_persona_id' => $conductor->id,
                'motivo_id' => $request->motivo_id,
                'area_destino_id' => $request->area_destino_id,
                'guardia_entrada_id' => $request->user()->id,
                'status' => 'ACTIVA'
            ]);

            $acceso = accesos_vehiculares::create([
                'folio' => 'V-VEH-' . now()->format('ymd') . '-' . strtoupper(substr(uniqid(), -3)),
                'vehiculo_id' => $vehiculo->id,
                'conductor_persona_id' => $conductor->id,
                'motivo_id' => $request->motivo_id,
                'area_destino_id' => $request->area_destino_id,
                'punto_acceso_id' => $request->punto_acceso_id ?? session('punto_acceso_id'),
                'guardia_entrada_id' => $request->user()->id,
                'status' => 'ACTIVA',
                'cajon_asignado' => $request->cajon_asignado ?? null,
                'fecha_hora_entrada' => now(),
            ]);
            
            Log::info('Acceso vehicular creado exitosamente:', ['id' => $acceso->id, 'folio' => $acceso->folio]);

            // Responder segun el tipo de solicitud
            if ($request->expectsJson()) {
                return response()->json([
                    'success' => true,
                    'message' => 'Vehiculo registrado: ' . $acceso->folio,
                    'folio' => $acceso->folio
                ]);
            }

            return redirect()->route('dashboard')->with('success', 'Vehiculo registrado: ' . $acceso->folio);

        } catch (\Exception $e) {
            Log::error('Error al registrar vehiculo:', [
                'message' => $e->getMessage(),
                'code' => $e->getCode(),
                'file' => $e->getFile(),
                'line' => $e->getLine()
            ]);

            if ($request->expectsJson()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Error: ' . $e->getMessage(),
                    'code' => $e->getCode()
                ], 500);
            }

            return redirect()->back()->with('error', 'Error al registrar vehiculo: ' . $e->getMessage());
        }
    }

    public function registrarSalida($id, Request $request)
        {
            $acceso = accesos_vehiculares::where('id', $id)
                ->where('status', 'ACTIVA')
                ->first();

            if (!$acceso) {
                return response()->json([
                    'success' => false,
                    'message' => 'El acceso vehicular no esta activo o ya fue cerrado'
                ], 400);
            }

            $acceso->update([
                'status' => 'CERRADA',
                'fecha_hora_salida' => now(),
                'guardia_salida_id' => $request->user()->id,
            ]);

            if ($request->expectsJson()) {
                return response()->json([
                    'success' => true,
                    'message' => 'Salida vehicular registrada'
                ]);
            }

            return redirect()
                ->back()
                ->with('success', 'Salida vehicular registrada');
        }  
}
