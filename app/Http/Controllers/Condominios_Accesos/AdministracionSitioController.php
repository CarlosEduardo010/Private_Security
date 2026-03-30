<?php
namespace App\Http\Controllers\Condominios_Accesos;

use App\Http\Controllers\Controller;
use App\Models\sitio_renta;
use App\Models\Pagos_Sitios\sitio_inquilino;
use App\Models\User;
use App\Models\Catalogos\catalogo_areas_destino;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Validation\ValidationException;
use Throwable;

class AdministracionSitioController extends Controller
{
    public function index()
    {
        $areas = catalogo_areas_destino::with(['renta', 'inquilinoAsignado'])->get();

        $inquilinos = User::whereHas('role', function ($q) {
            $q->where('nombre', 'Inquilino');
        })->get();

        return view('catalogos.administracion_sitios', compact('areas', 'inquilinos'));
    }

    public function guardarConfiguracion(Request $request)
    {
        try {
            if (Auth::user()->role->nombre !== 'Super_admin') {
                return response()->json(['message' => 'No autorizado'], 403);
            }

            $request->validate([
                'nombre' => 'required|max:255',
                'tipo' => 'required|in:AREA_COMUN,CASA_DEPARTAMENTO',
                'activo' => 'nullable|boolean',
                'costo' => 'nullable|numeric|min:0',
                'tipo_renta' => 'nullable|in:mensual,dia,hora',
                'inquilino_id' => 'nullable|exists:users,id',
                'dia_pago_vencimiento' => 'nullable|integer|between:1,31',
            ]);

            $area = catalogo_areas_destino::updateOrCreate(
                ['id' => $request->id],
                [
                    'nombre' => $request->nombre,
                    'tipo' => $request->tipo,
                    'activo' => $request->boolean('activo')
                ]
            );

            $area->renta()->updateOrCreate(
                ['area_destino_id' => $area->id],
                [
                    'costo' => $request->costo,
                    'tipo' => $request->tipo_renta
                ]
            );

            if ($request->tipo === 'CASA_DEPARTAMENTO' && $request->inquilino_id) {
                sitio_inquilino::updateOrCreate(
                    ['area_destino_id' => $area->id],
                    [
                        'inquilino_id' => $request->inquilino_id,
                        'dia_pago_vencimiento' => $request->dia_pago_vencimiento ?? 5,
                        'activo' => true
                    ]
                );
            } else {
                sitio_inquilino::where('area_destino_id', $area->id)->delete();
            }

            return response()->json($area->load(['renta', 'inquilinoAsignado']));
        } catch (ValidationException $e) {
            return response()->json([
                'message' => 'Error de validacion.',
                'errors' => $e->errors(),
            ], 422);
        } catch (Throwable $e) {
            Log::error('Error al guardar configuracion de sitio', [
                'request' => $request->all(),
                'exception' => $e->getMessage(),
            ]);

            return response()->json([
                'message' => 'No se pudo guardar la configuracion del sitio.',
                'error' => 'server_error',
                'debug_details' => config('app.debug') ? $e->getMessage() : null,
            ], 500);
        }
    }
}
