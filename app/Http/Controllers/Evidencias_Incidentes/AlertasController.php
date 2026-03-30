<?php

namespace App\Http\Controllers\Evidencias_Incidentes;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Evidencias_Incidentes\incidentes;
use App\Models\Visitas_bloqueos\visitas;
use App\Models\Vehiculos\accesos_vehiculares;
class AlertasController extends Controller
{
    public function index()
    {
        // 1. Intentos de acceso de personas bloqueadas hoy
        $bloqueosDetectados = incidentes::where('tipo', 'ACCESO_DENEGADO')
            ->whereDate('created_at', today())
            ->whereIn('status', ['ABIERTO', 'abierto'])
            ->with(['reportado_por'])
            ->orderByDesc('created_at')
            ->paginate(10, ['*'], 'bloqueos');

        // 2. Visitas con tiempo excedido (RN-15)
        $visitasVencidas = visitas::where('status', 'ACTIVA')
            ->where('fecha_hora_entrada', '<=', now()->subHours(24))
            ->with(['persona.empresa', 'areaDestino'])->paginate(10, ['*'], 'peatones');

        

        $vehiculosVencidos = accesos_vehiculares::where('status', 'ACTIVA')
            ->where('fecha_hora_entrada', '<=', now()->subHours(24))
            ->with(['conductor.empresa', 'vehiculo', 'areaDestino'])->paginate(10, ['*'], 'vehiculos');
            


        return view('alertas.index', compact('bloqueosDetectados'));
        }

        public function indexVisitasVencidas()
    {

        $visitasVencidas = visitas::where('status', 'ACTIVA')
            ->where('fecha_hora_entrada', '<=', now()->subHours(24))
            ->with(['persona.empresa', 'areaDestino'])->paginate(10, ['*'], 'peatones');


        return view('alertas.indexVisitasExcedidas', compact('visitasVencidas'));
        }

    public function indexVehiculosVencidos()
    {
        $vehiculosVencidos = accesos_vehiculares::where('status', 'ACTIVA')
            ->where('fecha_hora_entrada', '<=', now()->subHours(24))
            ->with(['conductor.empresa', 'vehiculo', 'areaDestino'])->paginate(10, ['*'], 'vehiculos');
            
        return view('alertas.indexVehiculosPermanenciaExcedida', compact(  'vehiculosVencidos'));
        }
}
