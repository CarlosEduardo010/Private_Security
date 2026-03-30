<?php

use App\Http\Controllers\Usuarios\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Usuarios\UserController;
use App\Http\Controllers\Dashboard\DashboardController;
use App\Http\Controllers\Catalogos\CatalogosIndex;
use App\Http\Controllers\Catalogos\CatalogoEmpresasController;
use App\Http\Controllers\Catalogos\CatalogoAreasDestinoController;
use App\Http\Controllers\Catalogos\CatalogoMotivosVisitaController;
use App\Http\Controllers\Catalogos\CatalogoTiposIdentificacionController;
use App\Http\Controllers\Visitas_bloqueos\VisitaController;
use App\Http\Controllers\Vehiculos\VehiculosController;
use App\Http\Controllers\Bitacora\AuditLogController;
use App\Http\Controllers\Condominios_Accesos\PuntosAccesoController;
use App\Http\Controllers\Condominios_Accesos\ReservacionesAreasController;
use App\Http\Controllers\Evidencias_Incidentes\IncidentesController;
use App\Http\Controllers\Visitas_bloqueos\bloqueoController;
use App\Http\Controllers\Usuarios\TurnoController;
use App\Http\Controllers\Evidencias_Incidentes\AlertasController;
use App\Models\Evidencias_Incidentes\incidentes;
use App\Models\Usuarios\persona;
use App\Models\Vehiculos\accesos_vehiculares;
use App\Http\Controllers\Usuarios\NotificacionesController;
use \App\Models\Visitas_bloqueos\bloqueo;
use App\Http\Controllers\Eventos_Calendario\CalendarioController;
use App\Http\Controllers\Eventos_Calendario\EventoController;
use App\Http\Controllers\Condominios_Accesos\AdministracionSitioController;
use App\Http\Controllers\Pagos_Sitios\PagoController;
use App\Http\Controllers\Usuarios\PerfilesUsuarioController;


Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', [DashboardController::class, 'index'])->middleware(['auth', 'verified'])->name('dashboard');
// RUTAS PUBLICAS
Route::get('/visitas/activar/{token}', [VisitaController::class, 'activarPorQr'])->name('visitas.activar_public');
Route::get('/visitas/activar-qr', [VisitaController::class, 'activarPorQr'])->name('visitas.activar_qr_legacy');

// RUTAS PARA CUALQUIER USUARIO LOGUEADO
Route::middleware(['auth'])->group(function () {
    Route::get('/notificaciones/{id}/leer', [NotificacionesController::class, 'leer'])->name('notificaciones.leer');
    Route::get('/notificaciones/leer/{id}', [NotificacionesController::class, 'leer'])->name('notificaciones.leer');
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
    Route::get('/perfil/qr-imagen', [PerfilesUsuarioController::class, 'qrImagen'])->name('perfil.qr_imagen');
    
    Route::get('/calendario', [CalendarioController::class, 'index'])->name('calendar.index');
    
    // API para el JS de FullCalendar
    Route::get('/api/eventos', [EventoController::class, 'getEventos']);
   


    
        // Vista principal de administración de rentas e inquilinos
        Route::get('/admin/sitios', [AdministracionSitioController::class, 'index'])->name('admin.sitios.index');
        
        // Guardar configuración de costos y asignación de usuarios
        Route::post('/admin/sitios/guardar', [AdministracionSitioController::class, 'guardarConfiguracion'])->name('admin.sitios.guardar');

    
    

    // Ruta para que el calendario obtenga las etiquetas dinámicas
    Route::get('/calendar/labels', [EventoController::class, 'labels'])->name('user.calendar.labels');

    Route::get('/admin/sitios', [AdministracionSitioController::class, 'index']);
});
//RUTAS PARA RECEPCION
Route::middleware(['auth', 'role:Recepcion|Administrador_Seguridad|Super_admin|Inquilino'])->group(function () {
    Route::get('/visitas/programadas/crear', [VisitaController::class, 'createProgramada'])->name('visitas.programadas.create');
    Route::post('/visitas/programadas',[VisitaController::class, 'storeProgramada'])->name('visitas.programadas.store');
    Route::get('/visitas/{id}/qr', [VisitaController::class, 'showQr'])->name('visitas.qr');
    Route::get('/mis-visitas-programadas', 
    [VisitaController::class, 'misVisitasProgramadas'])->name('visitas.programadas.mis')->middleware(['auth', 'role:RecepciÃ³n']);

});

// RUTAS PARA Guardia_de_Acceso
Route::middleware(['auth', 'role:Guardia_de_Acceso|Administrador_Seguridad|Recepcion|Inquilino'])->group(function () {
    Route::get('/visitas/registrar', [VisitaController::class, 'create'])->name('visitas.create');
    Route::post('/visitas/registrar', [VisitaController::class, 'store'])->name('visitas.store');
    Route::get('/dashboard/stats', action: [DashboardController::class, 'getStats'])->name('dashboard.api');    
    Route::post('/vehiculos/registrar', [VehiculosController::class, 'store'])->name('vehiculos.store');
    Route::post('/visitas/{id}/salida', [VisitaController::class, 'registrarSalida'])->name('visitas.salida');
    Route::post('/vehiculos/{id}/salida', [VehiculosController::class, 'registrarSalida'])->name('vehiculos.salida');
    
    Route::get('/api/personas/buscar/{folio}', function($folio) {
        try {
            $persona = persona::where('identificacion_folio', $folio)
                ->with('empresa')
                ->first();

            $bloqueo = bloqueo::where('identificador', strtoupper($folio))
                        ->where('estatus', 'ACTIVO')
                        ->first();

            if ($bloqueo) {
                $yaReportadoHoy = incidentes::where('descripcion', 'LIKE', "%ID: $folio%")
                    ->where('tipo', 'ACCESO_DENEGADO')
                    ->whereDate('created_at', now()->toDateString())
                    ->exists();

                if (!$yaReportadoHoy) {
                    $folioIncidente = 'INC-' . now()->format('ymd') . '-' . strtoupper(substr(uniqid(), -4));

                    incidentes::create([
                        'folio'           => $folioIncidente,
                        'reportado_por_id' => null,
                        'tipo'            => 'ACCESO_DENEGADO',
                        'prioridad'       => 'ALTA',
                        'descripcion'     => "Intento de acceso de sujeto bloqueado: " . ($persona->nombre ?? 'Sujeto Nuevo') . ". ID: " . $folio . ". Motivo original: " . $bloqueo->motivo,
                        'status'          => 'abierto',
                        'fecha_hora'      => now(),
                        'punto_acceso_id' => session('punto_acceso_id'),
                    ]);
                }
            }

            return response()->json([
                'persona' => $persona,
                'bloqueado' => !empty($bloqueo),
                'motivo_bloqueo' => $bloqueo->motivo ?? null
            ]);
        } catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500);
        }
    });



// API: BUSCAR VEHÃCULO (Corregida)
    Route::get('/api/vehiculos/buscar/{placa}', function($placa) {
        try {
            $placaUpper = strtoupper($placa);
            
            $acceso = accesos_vehiculares::whereHas('vehiculo', function($q) use ($placaUpper) {
                $q->where('placa', $placaUpper);
            })->with(['vehiculo', 'conductor.empresa'])->latest()->first();

            $bloqueo = bloqueo::where('identificador', $placaUpper)
                        ->where('estatus', 'ACTIVO')
                        ->first();

            if ($bloqueo) {
                $yaReportadoHoy = incidentes::where('descripcion', 'LIKE', "%PLACA: $placaUpper%")
                    ->where('tipo', 'ACCESO_DENEGADO')
                    ->whereDate('created_at', now()->toDateString())
                    ->exists();

                if (!$yaReportadoHoy) {
                    $folioIncidente = 'INC-' . now()->format('ymd') . '-' . strtoupper(substr(uniqid(), -4));

                    incidentes::create([
                        'folio'            => $folioIncidente,
                        'reportado_por_id' => null,
                        'tipo'             => 'ACCESO_DENEGADO',
                        'prioridad'        => 'ALTA',
                        'descripcion'      => "Intento de acceso vehicular bloqueado. PLACA: $placaUpper. Motivo original: " . $bloqueo->motivo,
                        'status'           => 'abierto',
                        'fecha_hora'       => now(),
                        'punto_acceso_id'  => session('punto_acceso_id'),
                    ]);
                }
            }
            return response()->json([
                'acceso' => $acceso,
                'bloqueado' => !empty($bloqueo),
                'motivo_bloqueo' => $bloqueo->motivo ?? null
            ]);
            
        } catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500);
        }
    });
    //
    // Listado principal de visitas
    Route::post('/visitas/store', [VisitaController::class, 'store'])->name('visitas.store');

Route::get('/api/personas/buscar/{folio}', function($folio) {
    try {
        $persona = persona::where('identificacion_folio', $folio)->first();
        
        $bloqueo = bloqueo::where('identificador', strtoupper($folio))
                    ->where('estatus', 'ACTIVO')
                    ->first();

        if ($bloqueo) {
            $yaReportadoHoy = incidentes::where('descripcion', 'LIKE', "%ID: $folio%")
                ->where('tipo', 'ACCESO_DENEGADO')
                ->whereDate('created_at', now()->toDateString())
                ->exists();

            if (!$yaReportadoHoy) {
                $folioIncidente = 'INC-' . now()->format('ymd') . '-' . strtoupper(substr(uniqid(), -4));

                incidentes::create([
                    'folio'           => $folioIncidente,
                    'reportado_por_id' => null,
                    'tipo'            => 'ACCESO_DENEGADO',
                    'prioridad'       => 'ALTA',
                    'descripcion'     => "Intento de acceso de sujeto bloqueado: " . ($persona->nombre ?? 'Sujeto Nuevo') . ". ID: " . $folio . ". Motivo original: " . $bloqueo->motivo,
                    'status'          => 'abierto',
                    'fecha_hora'      => now(),
                    'punto_acceso_id' => session('punto_acceso_id'),
                ]);
            }
        }
            return response()->json([
            'persona' => $persona,
            'bloqueado' => !empty($bloqueo),
            'motivo_bloqueo' => $bloqueo->motivo ?? null
        ]);
        
    } catch (\Exception $e) {
        return response()->json(['error' => $e->getMessage()], 500);
    }
});
        
});

Route::middleware(['auth', 'role:Super_admin|Inquilino'])->group(function () {

// Reservaciones de areas Comunes
    Route::get('/areas-comunes/reservaciones', [ReservacionesAreasController::class, 'index'])
        ->name('areas_comunes_reservaciones.index');
    Route::post('/areas-comunes/reservaciones', [ReservacionesAreasController::class, 'store'])
        ->name('areas_comunes_reservaciones.store');
    Route::put('/areas-comunes/reservaciones/{id}', [ReservacionesAreasController::class, 'update'])
        ->name('areas_comunes_reservaciones.update');
    Route::delete('/areas-comunes/reservaciones/{id}', [ReservacionesAreasController::class, 'destroy'])
        ->name('areas_comunes_reservaciones.destroy');
    // routes/api.php
    Route::get('/reservaciones/area/{area_id}', [ReservacionesAreasController::class, 'getEventosPorArea']);

    Route::get('/pagos', [PagoController::class, 'index'])->name('pagos.index');
    Route::post('/pagos/{id}/comprobante', [PagoController::class, 'subirComprobante'])->name('pagos.subir_comprobante');
    Route::get('/admin/pagos/revision', [PagoController::class, 'revisionAdmin'])->name('admin.pagos.revision');
    Route::post('/admin/pagos/{id}/validar', [PagoController::class, 'validarPago'])->name('admin.pagos.validar');

    // Ruta para generar el QR del Inquilino
    Route::post('/perfil/generar-qr', [PerfilesUsuarioController::class, 'generarQR'])->name('perfil.generarQR');
    Route::post('/perfil/familiar', [PerfilesUsuarioController::class, 'storeFamiliar'])->name('familiares.store');
    Route::delete('/perfil/familiar/{familiar}', [PerfilesUsuarioController::class, 'destroyFamiliar'])->name('familiares.destroy');
    
});
Route::middleware(['auth', 'role:Auditor|Administrador_Seguridad|Super_admin'])->group(function () {
// API: BUSCAR VEHÃCULO (Corregida)
    Route::get('/api/vehiculos/buscar/{placa}', function($placa) {
        try {
            $placaUpper = strtoupper($placa);
            
            $acceso = accesos_vehiculares::whereHas('vehiculo', function($q) use ($placaUpper) {
                $q->where('placa', $placaUpper);
            })->with(['vehiculo', 'conductor.empresa'])->latest()->first();

            $bloqueo = bloqueo::where('identificador', $placaUpper)
                        ->where('estatus', 'ACTIVO')
                        ->first();

            if ($bloqueo) {
                $yaReportadoHoy = incidentes::where('descripcion', 'LIKE', "%PLACA: $placaUpper%")
                    ->where('tipo', 'ACCESO_DENEGADO')
                    ->whereDate('created_at', now()->toDateString())
                    ->exists();

                if (!$yaReportadoHoy) {
                    $folioIncidente = 'INC-' . now()->format('ymd') . '-' . strtoupper(substr(uniqid(), -4));

                    incidentes::create([
                        'folio'            => $folioIncidente,
                        'reportado_por_id' => null,
                        'tipo'             => 'ACCESO_DENEGADO',
                        'prioridad'        => 'ALTA',
                        'descripcion'      => "Intento de acceso vehicular bloqueado. PLACA: $placaUpper. Motivo original: " . $bloqueo->motivo,
                        'status'           => 'abierto',
                        'fecha_hora'       => now(),
                        'punto_acceso_id'  => session('punto_acceso_id'),
                    ]);
                }
            }
            return response()->json([
                'acceso' => $acceso,
                'bloqueado' => !empty($bloqueo),
                'motivo_bloqueo' => $bloqueo->motivo ?? null
            ]);
            
        } catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500);
        }
    });
    // Listado principal de visitas
    Route::get('/visitas', [VisitaController::class, 'index'])->name('visitas.index');
    Route::post('/visitas/store', [VisitaController::class, 'store'])->name('visitas.store');
    Route::get('/accesos-vehiculares', [VehiculosController::class, 'index'])->name('vehiculos.index');

Route::get('/api/personas/buscar/{folio}', function($folio) {
    try {
        $persona = persona::where('identificacion_folio', $folio)->first();
        
        $bloqueo = bloqueo::where('identificador', strtoupper($folio))
                    ->where('estatus', 'ACTIVO')
                    ->first();

        if ($bloqueo) {
            $yaReportadoHoy = incidentes::where('descripcion', 'LIKE', "%ID: $folio%")
                ->where('tipo', 'ACCESO_DENEGADO')
                ->whereDate('created_at', now()->toDateString())
                ->exists();

            if (!$yaReportadoHoy) {
                $folioIncidente = 'INC-' . now()->format('ymd') . '-' . strtoupper(substr(uniqid(), -4));

                incidentes::create([
                    'folio'           => $folioIncidente,
                    'reportado_por_id' => null,
                    'tipo'            => 'ACCESO_DENEGADO',
                    'prioridad'       => 'ALTA',
                    'descripcion'     => "Intento de acceso de sujeto bloqueado: " . ($persona->nombre ?? 'Sujeto Nuevo') . ". ID: " . $folio . ". Motivo original: " . $bloqueo->motivo,
                    'status'          => 'abierto',
                    'fecha_hora'      => now(),
                    'punto_acceso_id' => session('punto_acceso_id'),
                ]);
            }
        }
            return response()->json([
            'persona' => $persona,
            'bloqueado' => !empty($bloqueo),
            'motivo_bloqueo' => $bloqueo->motivo ?? null
        ]);
        
    } catch (\Exception $e) {
        return response()->json(['error' => $e->getMessage()], 500);
    }
});

// RUTAS PARA SUPER ADMIN Y ADMINISTRADOR DE SEGURIDAD
Route::middleware(['auth', 'role:Super_admin|Administrador_Seguridad'])->group(function () {
    Route::get('/catalogos', [CatalogosIndex::class, 'index'])->name('catalogos.index');
    Route::get('/catalogos/catalogos', [CatalogosIndex::class, 'index'])->name('catalogos.catalogos.index');
    Route::get('/catalogos/empresas', [CatalogoEmpresasController::class, 'index'])->name('catalogos.empresas.index');
    Route::get('/catalogos/areas-destino', [CatalogoAreasDestinoController::class, 'index'])->name('catalogos.areas_destino.index');
    Route::get('/catalogos/motivos-visita', [CatalogoMotivosVisitaController::class, 'index'])->name('catalogos.motivos_visita.index');
    Route::get('/catalogos/tipos-identificacion', [CatalogoTiposIdentificacionController::class, 'index'])->name('catalogos.tipos_identificacion.index');
    Route::post('/catalogos/empresas', [CatalogoEmpresasController::class, 'store'])->name('catalogos.empresas.store');
    Route::post('/catalogos/areas_destino', [CatalogoAreasDestinoController::class, 'store'])->name('catalogos.areas_destino.store');
    Route::post('/catalogos/motivos_visita', [CatalogoMotivosVisitaController::class, 'store'])->name('catalogos.motivos_visita.store');
    Route::post('/catalogos/tipos_identificacion', [CatalogoTiposIdentificacionController::class, 'store'])->name('catalogos.tipos_identificacion.store');

   // Pantalla de Puntos de Acceso
    Route::get('/control-accesos/puntos', [PuntosAccesoController::class, 'index'])->name('control_accesos.puntos.index');
    Route::post('/control-accesos/puntos/registrar', [PuntosAccesoController::class, 'storePunto'])->name('control_accesos.puntos.store');

    // Pantalla de AsignaciÃ³n de Turnos (Usando el controlador especÃ­fico)
    Route::get('/control-accesos/turnos', [TurnoController::class, 'indexAsignaciones'])->name('control_accesos.turnos.index');
    Route::post('/control-accesos/turnos/asignar', [TurnoController::class, 'storeAsignacion'])->name('control_accesos.asignar_turno');
    Route::post('/control-accesos/puntos/{id}/toggle', [PuntosAccesoController::class, 'toggleStatus'])->name('control_accesos.puntos.toggle');
    
    // Listado y Registro
    Route::get('/incidentes', [IncidentesController::class, 'index'])->name('incidentes.index');
    Route::post('/incidentes', [IncidentesController::class, 'store'])->name('incidentes.store');
    
    // Detalle del Incidente (La que te daba error)
    Route::get('/incidentes/{id}', [IncidentesController::class, 'show'])->name('incidentes.show');
    
    // Seguimiento y Cierre (RN-21)
    Route::post('/incidentes/{id}/seguimiento', [IncidentesController::class, 'storeSeguimiento'])->name('incidentes.seguimiento');
    Route::post('/incidentes/{id}/cerrar', [IncidentesController::class, 'cerrar'])->name('incidentes.cerrar');

    // Rutas de Bloqueos
    Route::get('/bloqueos', [bloqueoController::class, 'indexBloqueos'])->name('bloqueos.index');
    Route::post('/bloqueos/registrar', [bloqueoController::class, 'store'])->name('bloqueos.store');
    Route::post('/bloqueos/{id}/toggle', [bloqueoController::class, 'toggle'])->name('bloqueos.toggle');

      Route::get('/audit-logs', [AuditLogController::class, 'index'])->name('audit_logs.index');
  Route::get('/bitacora/{id}', [AuditLogController::class, 'show'])->name('audit_logs.show');

    Route::get('/alertas/criticas', [AlertasController::class, 'index'])->name('alertas.index');
    Route::get('/alertas/criticas/vehiculos', [AlertasController::class, 'indexVehiculosVencidos'])->name('alertas.vehiculo.index');
    Route::get('/alertas/criticas/visitas', [AlertasController::class, 'indexVisitasVencidas'])->name('alertas.visitas.index');



    // Ruta para mostrar el formulario (Vista)
    Route::get('/comunicados', [NotificacionesController::class, 'indexComunicados'])
        ->name('comunicados.index');

    // Ruta para procesar el envío (POST)
    Route::post('/comunicados/enviar', [NotificacionesController::class, 'enviarComunicado'])
        ->name('comunicados.enviar');

    // API para eventos
     Route::post('/api/eventos', [EventoController::class, 'store'])->name('api.eventos.store');
     Route::delete('/api/eventos/{evento}', [EventoController::class, 'destroy']);

});

Route::middleware(['auth', 'role:Super_admin'])->group(function () {
    // Usamos resource para simplificar todas las rutas de usuarios (index, create, store, edit, etc.)
    Route::resource('usuarios', UserController::class)->names([
        'index' => 'usuarios.index',
        'create' => 'usuarios.create',
        'store' => 'usuarios.store',
    ]);

    // Ruta adicional para el estado (Activar/Desactivar)
    Route::post('/usuarios/{user}/toggle-status', [UserController::class, 'toggleStatus'])->name('usuarios.toggleStatus');
});
});

// Rutas API de búsqueda usadas por modales del dashboard.
// Se declaran al final para asegurar que esta versión sea la activa.
Route::middleware(['auth', 'role:Guardia_de_Acceso|Administrador_Seguridad|Recepcion|Inquilino|Super_admin|Auditor'])->group(function () {
    Route::get('/api/personas/buscar/{folio}', function($folio) {
        try {
            $persona = persona::where('identificacion_folio', $folio)->first();

            $bloqueo = bloqueo::where('identificador', strtoupper($folio))
                        ->where('estatus', 'ACTIVO')
                        ->first();

            if ($bloqueo) {
                $yaReportadoHoy = incidentes::where('descripcion', 'LIKE', "%ID: $folio%")
                    ->where('tipo', 'ACCESO_DENEGADO')
                    ->whereDate('created_at', now()->toDateString())
                    ->exists();

                if (!$yaReportadoHoy) {
                    $folioIncidente = 'INC-' . now()->format('ymd') . '-' . strtoupper(substr(uniqid(), -4));

                    incidentes::create([
                        'folio'           => $folioIncidente,
                        'reportado_por_id' => null,
                        'tipo'            => 'ACCESO_DENEGADO',
                        'prioridad'       => 'ALTA',
                        'descripcion'     => "Intento de acceso de sujeto bloqueado: " . ($persona->nombre ?? 'Sujeto Nuevo') . ". ID: " . $folio . ". Motivo original: " . $bloqueo->motivo,
                        'status'          => 'abierto',
                        'fecha_hora'      => now(),
                        'punto_acceso_id' => session('punto_acceso_id'),
                    ]);
                }
            }

            return response()->json([
                'persona' => $persona,
                'bloqueado' => !empty($bloqueo),
                'motivo_bloqueo' => $bloqueo->motivo ?? null
            ]);
        } catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500);
        }
    });

    Route::get('/api/vehiculos/buscar/{placa}', function($placa) {
        try {
            $placaUpper = strtoupper($placa);

            $acceso = accesos_vehiculares::whereHas('vehiculo', function($q) use ($placaUpper) {
                $q->where('placa', $placaUpper);
            })->with(['vehiculo', 'conductor.empresa'])->latest()->first();

            $bloqueo = bloqueo::where('identificador', $placaUpper)
                        ->where('estatus', 'ACTIVO')
                        ->first();

            if ($bloqueo) {
                $yaReportadoHoy = incidentes::where('descripcion', 'LIKE', "%PLACA: $placaUpper%")
                    ->where('tipo', 'ACCESO_DENEGADO')
                    ->whereDate('created_at', now()->toDateString())
                    ->exists();

                if (!$yaReportadoHoy) {
                    $folioIncidente = 'INC-' . now()->format('ymd') . '-' . strtoupper(substr(uniqid(), -4));

                    incidentes::create([
                        'folio'            => $folioIncidente,
                        'reportado_por_id' => null,
                        'tipo'             => 'ACCESO_DENEGADO',
                        'prioridad'        => 'ALTA',
                        'descripcion'      => "Intento de acceso vehicular bloqueado. PLACA: $placaUpper. Motivo original: " . $bloqueo->motivo,
                        'status'           => 'abierto',
                        'fecha_hora'       => now(),
                        'punto_acceso_id'  => session('punto_acceso_id'),
                    ]);
                }
            }

            return response()->json([
                'acceso' => $acceso,
                'bloqueado' => !empty($bloqueo),
                'motivo_bloqueo' => $bloqueo->motivo ?? null
            ]);
        } catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500);
        }
    });
});

require __DIR__.'/auth.php';
