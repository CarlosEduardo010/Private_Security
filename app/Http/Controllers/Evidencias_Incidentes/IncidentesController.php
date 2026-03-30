<?php

namespace App\Http\Controllers\Evidencias_Incidentes;

use App\Models\Evidencias_Incidentes\incidentes as Incidente;
use App\Models\Evidencias_Incidentes\evidencias_acceso;
use App\Models\Evidencias_Incidentes\incidente_seguimientos as IncidenteSeguimiento;
use Illuminate\Support\Facades\Storage;
use App\Models\Visitas_bloqueos\bloqueo;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
        class IncidentesController extends Controller{

        public function index(Request $request)
        {
            $query = Incidente::query()->with('realizadoPor');

            // RN-11: Prioridad de atención (ALTA > MEDIA > BAJA) [cite: 608]
            // Usamos CASE para PostgreSQL
            $incidentes = $query->orderByRaw("
                    CASE 
                        WHEN prioridad = 'ALTA' THEN 1 
                        WHEN prioridad = 'MEDIA' THEN 2 
                        WHEN prioridad = 'BAJA' THEN 3 
                        ELSE 4 
                    END ASC
                ")
                ->orderBy('created_at', 'desc')
                ->paginate(10);

            return view('incidentes.index', compact('incidentes'));
                }

            public function show($id)
                {
            // Cargamos el incidente con sus relaciones para trazabilidad [cite: 373, 383]
                    $incidente = Incidente::with(['reportado_por', 'seguimientos.usuario', 'evidencias'])
                        ->findOrFail($id);

                    return view('incidentes.show', compact('incidente'));
                }

        public function storeSeguimiento(Request $request, $id)
        {
            
            $request->validate([
                'nota' => 'required|string|min:10'
            ]);

            // Registrar el seguimiento [cite: 366]
            IncidenteSeguimiento::create([
                'incidente_id' => $id,
                'usuario_id' => $request->user()->id,
                'nota' => $request->nota,
            ]);

            // Actualizar estatus a SEGUIMIENTO si estaba ABIERTO
            $incidente = Incidente::findOrFail($id);
            if ($incidente->status === 'ABIERTO') {
                $incidente->update(['status' => 'SEGUIMIENTO']);
            }
            if ($request->has('solicitar_bloqueo')) {
            bloqueo::create([
                'sujeto_tipo' => $request->tipo_sujeto, 
                'identificador' => $request->identificador_sujeto,
                'motivo' => "Bloqueo sugerido por incidente: " . $incidente->folio,
                'autorizado_por' => $request->user()->id, 
                'estatus' => 'PENDIENTE_APROBACION' // Según flujo del manual
            ]);
}

            return back()->with('success', 'Nota de seguimiento agregada correctamente.');
        }

        // Dentro de IncidentesController.php

        private function generarFolio()
        {
            $fecha = now()->format('Ymd'); 
            
            $ultimoRegistroDia = Incidente::whereDate('created_at', today())
                ->latest('id')
                ->first();

            if (!$ultimoRegistroDia) {
                $secuencia = 1;
            } else {
                
                $ultimoFolio = explode('-', $ultimoRegistroDia->folio);
                $secuencia = (int) end($ultimoFolio) + 1;
            }

            return 'INC-' . $fecha . '-' . str_pad($secuencia, 4, '0', STR_PAD_LEFT);
        }

        public function cerrar($id)
        {
            $incidente = Incidente::with('seguimientos')->findOrFail($id);

            // RN-21: Validación de cierre formal [cite: 643]
            if ($incidente->seguimientos->isEmpty()) {
                return back()->withErrors(['error' => 'No se puede cerrar sin al menos una nota de seguimiento.']);
            }

            $incidente->update(['status' => 'CERRADO']);

            return back()->with('success', 'Incidente cerrado formalmente.');
        }
        public function store(Request $request)
            {
                $request->validate([
                    'tipo' => 'required',
                    'prioridad' => 'required',
                    'descripcion' => 'required',
                    'fotos.*' => 'image|mimes:jpeg,png,jpg|max:2048' // Validación de imágenes
                ]);

                $ultimoId = Incidente::max('id') ?? 0;
                $folio = 'INC-' . date('Ymd') . '-' . str_pad($ultimoId + 1, 4, '0', STR_PAD_LEFT);

                $incidente = Incidente::create([
                'folio' => $this->generarFolio(), 
                'tipo' => 'ACCESO_DENEGADO',     
                'prioridad' => 'ALTA',           
                'descripcion' => "Intento de acceso detectado para sujeto bloqueado: " . $request->descripcion,
                'status' => 'ABIERTO',
                'reportado_por_id' => $request->user()->id,
                'punto_acceso_id' => session('punto_acceso_id'),
                'fecha_hora' => now(),
            ]);

                // Guardado de Fotos en Disco Local [cite: 69]
                if ($request->hasFile('fotos')) {
                    foreach ($request->file('fotos') as $foto) {
                        $path = $foto->store('evidencias/incidentes', 'public');
                        
                        // Registro en la tabla de evidencias [cite: 347]
                        DB::table('evidencias_acceso')->insert([
                            'tipo_ref' => 'INCIDENTE',
                            'ref_id' => $incidente->id,
                            'archivo_url' => $path,
                            'tipo_archivo' => 'FOTO',
                            'created_at' => now()
                        ]);
                    }
                }

                return redirect()->back()->with('success', "Incidente registrado con folio: $folio");
            }

        public function verificarBloqueo(Request $request)
        {
            $identificador = $request->identificador; // Puede ser Placa o DNI

            $bloqueo = bloqueo::where('identificador', $identificador)
                ->where('estatus', 'ACTIVO')
                ->first();

            if ($bloqueo) {
                // Si hay bloqueo, el manual indica que se debe notificar inmediatamente
                return response()->json([
                    'bloqueado' => true,
                    'mensaje' => 'ALERTA: El sujeto/vehículo se encuentra en LISTA NEGRA.',
                    'motivo' => $bloqueo->motivo,
                    'color' => 'red'
                ]);
            }

            return response()->json(['bloqueado' => false]);
        }
        

        }
