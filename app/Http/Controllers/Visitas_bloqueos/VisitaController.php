<?php

namespace App\Http\Controllers\Visitas_bloqueos;

use App\Http\Controllers\Controller;
use App\Models\Usuarios\persona; // Tu modelo de personas
use App\Models\Visitas_bloqueos\visitas; // Tu modelo de visitas
use App\Models\Catalogos\catalogo_tipos_identificacion;
use App\Models\Catalogos\catalogo_empresas;
use App\Models\Catalogos\catalogo_motivos_visita;
use App\Models\Catalogos\catalogo_areas_destino;
use App\Models\Usuarios\perfiles_usuario;
use App\Models\Usuarios\familiar;
use App\Models\Visitas_bloqueos\bloqueo;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use SimpleSoftwareIO\QrCode\Facades\QrCode;
use Illuminate\Support\Facades\Auth;


class VisitaController extends Controller
{
    // App\Http\Controllers\VisitasController.php
    public function index(Request $request)
    {
        $query = visitas::with(['persona.empresa', 'areaDestino', 'puntoAcceso']);

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('excedido')) {
            $query->where('fecha_hora_entrada', '<=', now()->subHours(12));
        }

        if ($request->filled('desde')) {
            $query->whereDate('fecha_hora_entrada', '>=', $request->desde);
        }

        if ($request->filled('hasta')) {
            $query->whereDate('fecha_hora_entrada', '<=', $request->hasta);
        }

        if ($request->filled('persona')) {
            $term = $request->persona;
            $query->whereHas('persona', function ($q) use ($term) {
                $q->where('nombre', 'like', "%{$term}%")
                ->orWhere('apellidos', 'like', "%{$term}%");
            });
        }

        if ($request->filled('identificacion')) {
            $folio = $request->identificacion;
            $query->whereHas('persona', function ($q) use ($folio) {
                $q->where('identificacion_folio', 'like', "%{$folio}%");
            });
        }

        if ($request->filled('empresa_id')) {
            $empresaId = $request->empresa_id;
            $query->whereHas('persona', function ($q) use ($empresaId) {
                $q->where('empresa_id', $empresaId);
            });
        }

        if ($request->filled('tipo_persona')) {
            $tipoPersona = $request->tipo_persona;
            $query->whereHas('persona', function ($q) use ($tipoPersona) {
                if ($tipoPersona === 'inquilino') {
                    $q->where(function ($subQ) {
                        $subQ->where('identificacion_folio', 'like', 'INQ-%')
                            ->orWhere('identificacion_folio', 'like', 'FAM-%');
                    });
                } elseif ($tipoPersona === 'visitante') {
                    $q->where(function ($subQ) {
                        $subQ->whereNull('identificacion_folio')
                            ->orWhere(function ($nestedQ) {
                                $nestedQ->where('identificacion_folio', 'not like', 'INQ-%')
                                    ->where('identificacion_folio', 'not like', 'FAM-%');
                            });
                    });
                }
            });
        }

        if ($request->filled('area_destino_id')) {
            $query->where('area_destino_id', $request->area_destino_id);
        }


        $visitas = $query->orderByDesc('fecha_hora_entrada')
            ->paginate(10)
            ->withQueryString();

        $empresas = catalogo_empresas::where('activo', true)->get();
        $areas = catalogo_areas_destino::where('activo', true)->get();

        return view('accesos_peatones.index', compact('visitas', 'empresas', 'areas'));
    }
    public function create()
        {
            // Necesitamos los catalogos para los selects del formulario
            $empresas = catalogo_empresas::where('activo', true)->get();
            $motivos = catalogo_motivos_visita::where('activo', true)->get();
            $areas = catalogo_areas_destino::where('activo', true)->get();
            $identificaciones = catalogo_tipos_identificacion::where('activo', true)->get();

            return view('visitas.create', compact('empresas', 'motivos', 'areas', 'identificaciones', 'puntosAcceso'));
        }
    public function createProgramada()
    {
        // Necesitamos los catalogos para los selects del formulario
        $empresas = catalogo_empresas::where('activo', true)->get();
        $motivos = catalogo_motivos_visita::where('activo', true)->get();
        $areas = catalogo_areas_destino::where('activo', true)->get();
        $identificaciones = catalogo_tipos_identificacion::where('activo', true)->get();
        $puntosAcceso = \App\Models\Condominios_Accesos\puntos_acceso::where('activo', true)->get();
        return view('visitas.create-programada', compact('empresas', 'motivos', 'areas', 'identificaciones', 'puntosAcceso'));
    }
    // Guarda el registro en la base de datos
    public function store(Request $request)
{
    // 0. Validar datos (Evita el error 23502 antes de tocar la base de datos)
    $request->validateWithBag('peaton', [
        'identificacion_folio' => 'nullable|string',
        'nombre' => 'required|string',
        'apellidos' => 'required|string',
        'motivo_id' => 'required|integer',
        'area_destino_id' => 'required|integer',
        'punto_acceso_id' => 'required|integer',
    ]);

    // 1. Bloqueo: impedir registro si el identificador esta en lista negra
$folioNormalizado = strtoupper(trim((string) $request->identificacion_folio));

$bloqueo = bloqueo::where('identificador', $folioNormalizado)
    ->where('estatus', 'ACTIVO')
    ->first();

if ($bloqueo) {
    return redirect()
        ->back()
        ->withErrors(['error' => 'Acceso denegado: el visitante estÃ¡ en lista negra. Motivo: ' . $bloqueo->motivo], 'peaton')
        ->withInput();
}

    // 2. Buscar o Crear Persona (RF-9: Registro unico)
    $persona = persona::updateOrCreate(
        ['identificacion_folio' => $request->identificacion_folio],
        [
            'nombre' => $request->nombre,
            'apellidos' => $request->apellidos,
            'empresa_id' => $request->empresa_id,
            'tipo_identificacion_id' => $request->tipo_identificacion_id,
            'activo' => true
        ]
    );

    // 2.1 Validación: no permitir otra visita si ya está dentro
    $visitaActiva = visitas::where('persona_id', $persona->id)
        ->where('status', 'ACTIVA')
        ->whereNull('fecha_hora_salida')
        ->exists();

    if ($visitaActiva) {
        return redirect()
            ->back()
            ->withErrors(['error' => 'Esta persona ya tiene una visita activa en sitio. Registra su salida antes de crear una nueva.'], 'peaton')
            ->withInput();
    }

    // 2. Crear Registro de Visita
    $visita = visitas::create([
        'folio' => 'V-' . now()->format('ymd') . '-' . strtoupper(substr(uniqid(), -4)),
        'persona_id' => $persona->id, 
        'motivo_id' => $request->motivo_id, 
        'area_destino_id' => $request->area_destino_id,
                    'punto_acceso_id' => $request->punto_acceso_id ?? session('punto_acceso_id'), 
        'status' => $request->status ?? 'ACTIVA', 
        'guardia_entrada_id' => Auth::id(), // Usar Auth::id() es mas seguro    
        'punto_acceso_id' => $request->punto_acceso_id ?? session('punto_acceso_id'), // Selección manual o sesión
        'autorizacion_id' => $request->autorizacion_id ?? null, 
        'fecha_hora_entrada' => now(), 
    ]);

    return redirect()->route('dashboard')->with('success', "Entrada registrada: {$visita->folio}");
}
    public function registrarSalida($id, Request $request)
        {
            $visita = visitas::where('id', $id)
                ->where('status', 'ACTIVA')
                ->first();

            if (!$visita) {
                return response()->json([
                    'success' => false,
                    'message' => 'La visita no está activa o ya fue cerrada'
                ], 400);
            }

            $visita->update([
                'status' => 'CERRADA',
                'fecha_hora_salida' => now(),
                'guardia_salida_id' => $request->user()->id,
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Salida registrada correctamente'
            ]);
        }
        // Metodo para registrar visitas programadas
    public function storeProgramada(Request $request)
            {
                $request->validate([
                    'tipo_identificacion_id' => 'required|integer',
                    'identificacion_folio' => 'nullable|string',
                    'nombre' => 'required|string',
                    'apellidos' => 'required|string',
                    'empresa_id' => 'nullable|integer',
                    'motivo_id' => 'required|integer',
                    'area_destino_id' => 'required|integer',
                    'punto_acceso_id' => 'required|integer',
                    'valida_desde' => 'required|date',
                    'valida_hasta' => 'required|date|after:valida_desde',
                ]);

                // 
                                if ($request->filled('identificacion_folio')) {
                    $persona = persona::updateOrCreate(
                        ['identificacion_folio' => $request->identificacion_folio],
                        [
                            'tipo_identificacion_id' => $request->tipo_identificacion_id,
                            'nombre' => $request->nombre,
                            'apellidos' => $request->apellidos,
                            'empresa_id' => $request->empresa_id,
                            'activo' => true
                        ]
                    );
                } else {
                    $persona = persona::create([
                        'identificacion_folio' => null,
                        'tipo_identificacion_id' => $request->tipo_identificacion_id,
                        'nombre' => $request->nombre,
                        'apellidos' => $request->apellidos,
                        'empresa_id' => $request->empresa_id,
                        'activo' => true
                    ]);
                }

                // 21¸ Visita PENDIENTE
                $visita = visitas::create([
                    'folio' => 'VP-' . now()->format('ymd') . '-' . strtoupper(substr(uniqid(), -4)),
                    'persona_id' => $persona->id,
                    'motivo_id' => $request->motivo_id,
                    'area_destino_id' => $request->area_destino_id,
                    'punto_acceso_id' => $request->punto_acceso_id ?? session('punto_acceso_id'),
                    'status' => 'PENDIENTE',
                    'qr_token' => Str::uuid(),
                    'valida_desde' => $request->valida_desde,
                    'valida_hasta' => $request->valida_hasta,
                    'recepcionista_id' => Auth::id(), 
                    'created_at' => now(),
                ]);

                return redirect()->route('visitas.qr', $visita->id)->with('success', "Visita programada creada. Muestra este QR al visitante.");
           }
    public function showQr($id)
            {
                $visita = visitas::findOrFail($id);

                $qr = QrCode::size(250)->generate(
                    route('visitas.activar_public', ['token' => $visita->qr_token])
                                );

                return view('visitas.qr', compact('visita', 'qr'));
            }
    public function activarPorQr(Request $request)
            {
                $token = $request->token;

                // Caso 1: Residente/Inquilino/Familiar
                if (str_starts_with($token, 'INQ-') || str_starts_with($token, 'FAM-')) {
                    $datos = str_starts_with($token, 'INQ-')
                        ? perfiles_usuario::where('qr', $token)->first()
                        : familiar::where('qr', $token)->first();

                    if (!$datos) {
                        return view('visitas.error', ['message' => 'Codigo no valido']);
                    }

                    if (str_starts_with($token, 'INQ-')) {
                        $inquilino = $datos->user;
                        if (!$inquilino) {
                            return view('visitas.error', ['message' => 'Inquilino no encontrado']);
                        }

                        $partesNombre = preg_split('/\s+/', trim((string) $inquilino->name), 2);
                        $nombre = $partesNombre[0] ?? 'INQUILINO';
                        $apellidos = $partesNombre[1] ?? 'SIN_APELLIDO';
                    } else {
                        $nombre = $datos->nombre ?? 'FAMILIAR';
                        $apellidos = $datos->apellido ?? 'SIN_APELLIDO';
                    }

                    $tipoNombre = str_starts_with($token, 'INQ-')
                        ? 'ACCESO_INQUILINO'
                        : 'ACCESO_FAMILIAR';

                    $tipoIdentificacionId = persona::where('identificacion_folio', $token)
                        ->value('tipo_identificacion_id')
                        ?? catalogo_tipos_identificacion::where('nombre', $tipoNombre)->value('id')
                        ?? (str_starts_with($token, 'INQ-')
                            ? catalogo_tipos_identificacion::where('nombre', 'ACCESO_INQULINO')->value('id')
                            : null)
                        ?? catalogo_tipos_identificacion::where('activo', true)->value('id')
                        ?? catalogo_tipos_identificacion::query()->value('id');

                    if (!$tipoIdentificacionId) {
                        return view('visitas.error', ['message' => 'No hay tipos de identificacion configurados']);
                    }

                    $persona = persona::updateOrCreate(
                        ['identificacion_folio' => $token],
                        [
                            'tipo_identificacion_id' => $tipoIdentificacionId,
                            'nombre' => $nombre,
                            'apellidos' => $apellidos,
                            'activo' => true,
                        ]
                    );

                    $ultimoMovimiento = visitas::where('qr_token', $token)
                        ->where('folio', 'like', 'RES-%')
                        ->latest('id')
                        ->value('observaciones');

                    $movimiento = str_contains((string) $ultimoMovimiento, 'MOVIMIENTO:ENTRADA')
                        ? 'SALIDA'
                        : 'ENTRADA';

                    $momento = now();

                    $visita = visitas::create([
                        'folio' => 'RES-' . now()->format('ymd') . '-' . strtoupper(Str::random(4)),
                        'persona_id' => $persona->id,
                        'motivo_id' => 1,
                        'area_destino_id' => 1,
                        'status' => 'CERRADA',
                        'fecha_hora_entrada' => $momento,
                        'fecha_hora_salida' => $momento,
                        'guardia_entrada_id' => Auth::id(),
                        'punto_acceso_id' => $request->punto_acceso_id ?? session('punto_acceso_id'),
                        'qr_token' => null,
                        'observaciones' => 'MOVIMIENTO:' . $movimiento,
                    ]);

                    return view('visitas.activated', compact('visita', 'movimiento'));
                }

                // Caso 2: Visitas programadas
                $visita = visitas::where('qr_token', $token)
                    ->where('status', 'PENDIENTE')
                    ->whereNull('qr_usado_en')
                    ->firstOrFail();

                // validar ventana de tiempo
                if (
                    now()->lt($visita->valida_desde) ||
                    now()->gt($visita->valida_hasta)
                ) {
                    return view('visitas.fuerahorario');
                }

                $visita->update([
                    'status' => 'ACTIVA',
                    'fecha_hora_entrada' => now(),
                    'guardia_entrada_id' => Auth::id(),
                    'punto_acceso_id' => $request->punto_acceso_id ?? session('punto_acceso_id'), // Selección manual o sesión
                    'qr_usado_en' => now(),
                ]);

                return view('visitas.activated', compact('visita'));
            }
    public function misVisitasProgramadas()
        {
            $desde = now()->subMonth();

            $visitas = visitas::with(['persona.empresa', 'areaDestino'])
                ->whereNotNull('qr_token') // solo programadas
                ->where('recepcionista_id', Auth::id())
                ->where('created_at', '>=', $desde)
                ->orderByDesc('created_at')
                ->get()
                ->groupBy('status');

            return view('visitas.programadas.mis-visitas', [
                'pendientes' => $visitas->get('PENDIENTE', collect()),
                'activas'    => $visitas->get('ACTIVA', collect()),
                'cerradas'   => $visitas->get('CERRADA', collect()),
                'canceladas' => $visitas->get('CANCELADA', collect()),
            ]);
        }

}
