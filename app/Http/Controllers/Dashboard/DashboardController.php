<?php

namespace App\Http\Controllers\Dashboard;

use App\Http\Controllers\Controller;
use App\Models\Visitas_bloqueos\visitas;
use App\Models\Vehiculos\accesos_vehiculares;
use App\Models\Catalogos\catalogo_empresas;
use App\Models\Catalogos\catalogo_motivos_visita;
use App\Models\Catalogos\catalogo_areas_destino;
use App\Models\Catalogos\catalogo_tipos_identificacion;
use App\Models\Condominios_Accesos\puntos_acceso;
use App\Models\Evidencias_Incidentes\incidentes;
use App\Models\Rol;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use PhpParser\Node\Name;

class DashboardController extends Controller
{
    private function excluirAccesosResidente($query)
    {
        return $query->where(function ($q) {
            $q->whereNull('qr_token')
              ->orWhere(function ($q2) {
                  $q2->where('qr_token', 'not like', 'INQ-%')
                     ->where('qr_token', 'not like', 'FAM-%');
              });
        })->where('folio', 'not like', 'RES-%');
    }

    public function index()
    {
        
        $hoy = now()->startOfDay();

        // 1. Alertas de Lista Negra (Intentos de acceso denegados hoy)
        // Buscamos en incidentes los tipos de 'ACCESO_DENEGADO'
        $alertasCriticas = incidentes::where('tipo', 'ACCESO_DENEGADO')
            ->where('created_at', '>=', $hoy)
            ->whereIn('status', ['ABIERTO', 'abierto'])
            ->latest()
            ->get();

        // 2. Alertas de Permanencia (Visitas 'ACTIVA' con más de 24 horas en sitio)
        $permanenciaExcedida = visitas::where('status', 'ACTIVA')
            ->where('fecha_hora_entrada', '<=', now()->subHours(24))
            ->count();
        // 1. Cargar Catálogos para los Modales (Evita el error Undefined variable)
        $identificaciones = catalogo_tipos_identificacion::where('activo', true)->get();
        $empresas = catalogo_empresas::where('activo', true)->get();
        $motivos = catalogo_motivos_visita::where('activo', true)->get();
        $areas = catalogo_areas_destino::where('activo', true)->get();
        $puntosAcceso = puntos_acceso::where('activo', true)->get();

        // 2. Métricas del Dashboard (Objetivo: Vista rápida) 
        $peatonesEnSitio = $this->excluirAccesosResidente(
            visitas::where('status', 'ACTIVA')
        )->count();
        $vehiculosEnSitio = accesos_vehiculares::where('status', 'ACTIVA')->count();
        
        // Usamos created_at para evitar errores de columna inexistente 
        // no cuenta las visitas en estado "PENDIENTE"
        $entradasHoy = $this->excluirAccesosResidente(
                        visitas::where('created_at', '>=', $hoy)
                              ->where('status', '!=', 'PENDIENTE')
                    )->count() +
                   accesos_vehiculares::where('created_at', '>=', $hoy)
                         ->where('status', '!=', 'PENDIENTE')
                         ->count();
                         
        // 3. Monitor de actividad (Monitor en vivo) - Combina visitas y accesos vehiculares
        $visitasRecientes = $this->excluirAccesosResidente(
                visitas::with(['persona.empresa', 'areaDestino', 'puntoAcceso'])
                    ->where('created_at', '>=', $hoy)
            )
            ->latest()
            ->get()
            ->map(function($visit) {
                return [
                    'id' => 'V-' . $visit->id,
                    'folio' => $visit->folio,
                    'tipo' => 'PEATONAL',
                    'persona' => [
                        'nombre' => $visit->persona->nombre ?? 'N/A',
                        'apellidos' => $visit->persona->apellidos ?? '',
                        'empresa' => [
                            'nombre' => $visit->persona->empresa->nombre ?? 'Sin Empresa'
                        ]
                    ],
                    'area_destino' => [
                        'nombre' => $visit->areaDestino->nombre ?? 'N/A'
                    ],
                    'punto_acceso' => [
                        'nombre' => $visit->puntoAcceso->nombre ?? 'N/A'
                    ],
                    'fecha_hora_entrada' => $visit->status === 'PENDIENTE' ? 'Pendiente' : ($visit->fecha_hora_entrada ?? $visit->created_at),
                    'status' => $visit->status
                ];
            });

        $accesoVehicularReciente = accesos_vehiculares::with(['conductor.empresa', 'areaDestino', 'vehiculo', 'puntoAcceso'])
            ->where('created_at', '>=', $hoy)
            ->latest()
            ->get()
            ->map(function($acceso) {
                return [
                    'id' => 'AV-' . $acceso->id,
                    'folio' => $acceso->folio,
                    'tipo' => 'VEHICULAR',
                    'persona' => [
                        'nombre' => $acceso->conductor->nombre ?? 'N/A',
                        'apellidos' => $acceso->conductor->apellidos ?? '',
                        'empresa' => [
                            'nombre' => $acceso->conductor->empresa->nombre ?? 'Sin Empresa'
                        ]
                    ],
                    'vehiculo' => [
                        'marca' => $acceso->vehiculo->marca ?? 'N/A',
                        'modelo' => $acceso->vehiculo->modelo ?? '',
                        'placa' => $acceso->vehiculo->placa ?? 'N/A'
                    ],
                    'area_destino' => [
                        'nombre' => $acceso->areaDestino->nombre ?? 'N/A'
                    ],
                    'punto_acceso' => [
                        'nombre' => $acceso->puntoAcceso->nombre ?? 'N/A'
                    ],
                    'fecha_hora_entrada' => $acceso->fecha_hora_entrada ?? $acceso->created_at,
                    'status' => $acceso->status
                ];
            });

        // Combinar y ordenar por fecha
        $recientes = collect()
            ->merge($visitasRecientes)
            ->merge($accesoVehicularReciente)
            ->sortByDesc('fecha_hora_entrada')
            ->take(10)
            ->values();

            $pendientes = collect();

            $pendientes = visitas::with(['persona.empresa', 'areaDestino'])
                ->whereNotNull('qr_token')
                ->where('recepcionista_id', Auth::id())
                ->where('status', 'PENDIENTE')
                ->where('created_at', '>=', now()->subMonth())
                ->orderByDesc('created_at')
                ->paginate(10);
        

        return view('dashboard.dashboard', compact(
            'peatonesEnSitio', 
            'vehiculosEnSitio', 
            'entradasHoy', 
            'recientes',
            'empresas', 
            'motivos', 
            'areas',
            'identificaciones',
            'puntosAcceso',
            'pendientes',
            'alertasCriticas',
            'permanenciaExcedida',
            
        ));
        
    }

    // Método para la actualización en tiempo real (API) 
    public function getStats(Request $request)
                {
                    $hoy = now()->startOfDay();
                    $search = $request->query('search', '');

                    // Visitas recientes
        $visitasQuery = $this->excluirAccesosResidente(
                visitas::with(['persona.empresa', 'areaDestino', 'puntoAcceso'])
                    ->where('created_at', '>=', $hoy)
            );

            if ($search) {
                $visitasQuery->where(function ($q) use ($search) {
                    $q->whereHas('persona', function ($q2) use ($search) {
                        $q2->where('nombre', 'like', "%{$search}%")
                        ->orWhere('apellidos', 'like', "%{$search}%");
                    })
                    ->orWhereHas('persona.empresa', function ($q2) use ($search) {
                        $q2->where('nombre', 'like', "%{$search}%");
                    });
                });
            }


        $visitasRecientes = $visitasQuery->latest()
            ->get()
            ->map(function($visit) {
                return [
                    'id' => 'V-' . $visit->id,
                    'folio' => $visit->folio,
                    'tipo' => 'PEATONAL',
                    'persona' => [
                        'nombre' => $visit->persona->nombre ?? 'N/A',
                        'apellidos' => $visit->persona->apellidos ?? '',
                        'empresa' => [
                            'nombre' => $visit->persona->empresa->nombre ?? 'Sin Empresa'
                        ]
                    ],
                    'area_destino' => [
                        'nombre' => $visit->areaDestino->nombre ?? 'N/A'
                    ],
                    'punto_acceso' => [
                        'nombre' => $visit->puntoAcceso->nombre ?? 'N/A'
                    ],
                    'fecha_hora_entrada' => $visit->status === 'PENDIENTE' ? 'Pendiente' : ($visit->fecha_hora_entrada ?? $visit->created_at),
                    'status' => $visit->status
                ];
            });

        // Accesos vehiculares recientes
        $vehiculosQuery = accesos_vehiculares::with(['conductor.empresa', 'areaDestino', 'vehiculo', 'puntoAcceso'])
             ->where('created_at', '>=', $hoy);

                if ($search) {
                    $vehiculosQuery->where(function ($q) use ($search) {
                        $q->whereHas('conductor', function ($q2) use ($search) {
                            $q2->where('nombre', 'like', "%{$search}%")
                            ->orWhere('apellidos', 'like', "%{$search}%");
                        })
                        ->orWhereHas('conductor.empresa', function ($q2) use ($search) {
                            $q2->where('nombre', 'like', "%{$search}%");
                        })
                        ->orWhereHas('vehiculo', function ($q2) use ($search) {
                            $q2->where('placa', 'like', "%{$search}%")
                            ->orWhere('marca', 'like', "%{$search}%")
                            ->orWhere('modelo', 'like', "%{$search}%");
                        });
                    });
                }


        $accesoVehicularReciente = $vehiculosQuery->latest()
            ->get()
            ->map(function($acceso) {
                return [
                    'id' => 'AV-' . $acceso->id,
                    'folio' => $acceso->folio,
                    'tipo' => 'VEHICULAR',
                    'persona' => [
                        'nombre' => $acceso->conductor->nombre ?? 'N/A',
                        'apellidos' => $acceso->conductor->apellidos ?? '',
                        'empresa' => [
                            'nombre' => $acceso->conductor->empresa->nombre ?? 'Sin Empresa'
                        ]
                    ],
                    'vehiculo' => [
                        'marca' => $acceso->vehiculo->marca ?? 'N/A',
                        'modelo' => $acceso->vehiculo->modelo ?? '',
                        'placa' => $acceso->vehiculo->placa ?? 'N/A'
                    ],
                    'area_destino' => [
                        'nombre' => $acceso->areaDestino->nombre ?? 'N/A'
                    ],
                    'punto_acceso' => [
                        'nombre' => $acceso->puntoAcceso->nombre ?? 'N/A'
                    ],
                    'fecha_hora_entrada' => $acceso->fecha_hora_entrada ?? $acceso->created_at,
                    'status' => $acceso->status
                ];
            });

        // Combinar y ordenar
        $recientes = collect()
            ->merge($visitasRecientes)
            ->merge($accesoVehicularReciente)
            ->sortByDesc('fecha_hora_entrada')
            ->take(10)
            ->values();
            
            $vencidas = visitas::where('status', 'ACTIVA')
            ->where('fecha_hora_entrada', '<=', now()->subHours(24))
            ->get()
            ->map(fn($v) => [
                'id' => $v->id,
                'nombre' => $v->persona->nombre . ' ' . $v->persona->apellidos,
                'hora' => $v->fecha_hora_entrada->diffForHumans(),
                'tipo' => 'PEATONAL'
    ]);
        
        return response()->json([
            'peatonesEnSitio' => $this->excluirAccesosResidente(
                visitas::where('status', 'ACTIVA')
            )->count(),
            'vehiculosEnSitio' => accesos_vehiculares::where('status', 'ACTIVA')->count(),
            'entradasHoy' => $this->excluirAccesosResidente(
                                visitas::where('created_at', '>=', $hoy)
                                     ->where('status', '!=', 'PENDIENTE')
                            )->count() +
                             accesos_vehiculares::where('created_at', '>=', $hoy)
                             ->where('status', '!=', 'PENDIENTE')
                             ->count(),
            'recientes' => $recientes,
            'listaVencidas' => $vencidas,
            'permanenciaExcedida' => $vencidas->count()
        ])
        ;
        
    }

}
