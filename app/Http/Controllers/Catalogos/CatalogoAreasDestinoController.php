<?php

namespace App\Http\Controllers\Catalogos;
use App\Http\Controllers\Controller;
use App\Models\Catalogos\catalogo_areas_destino;
use App\Models\Pagos_Sitios\sitio_inquilino;
use App\Models\Pagos_Sitios\sitio_renta;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\ValidationException;
use Throwable;

class CatalogoAreasDestinoController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
{
    // Obtenemos las áreas con sus relaciones de renta e inquilino
    $areas_destino = catalogo_areas_destino::with(['renta', 'inquilinoAsignado'])
        ->orderBy('nombre')
        ->paginate(10)
        ->withQueryString();

    // Obtenemos solo los usuarios con rol 'Inquilino'
    $inquilinos = User::whereHas('role', function($q) {
        $q->where('nombre', 'Inquilino');
    })->select('id', 'name')->get();

    // Pasamos ambas variables a la vista
    return view('catalogos.areas_destino', compact('areas_destino', 'inquilinos'));
}
    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        try {
            $request->validate([
                'nombre' => 'required|max:255',
                'tipo' => 'required|in:AREA_COMUN,CASA_DEPARTAMENTO',
                'activo' => 'nullable|boolean',
                'foto' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
                'costo' => 'nullable|numeric|min:0',
                'tipo_renta' => 'nullable|in:mensual,dia,hora',
                'inquilino_id' => 'nullable|exists:users,id',
                'dia_pago_vencimiento' => 'nullable|integer|between:1,31',
            ]);

            $existingArea = $request->id ? catalogo_areas_destino::find($request->id) : null;

            // Si encuentra un registro con ese ID, lo actualiza. Si no, lo crea.
            $data = [
                'nombre' => $request->nombre,
                'tipo' => $request->tipo,
                'activo' => $request->boolean('activo'),
            ];

            if ($request->hasFile('foto')) {
                if ($existingArea?->foto_path) {
                    Storage::disk('public')->delete($existingArea->foto_path);
                }

                $data['foto_path'] = $request->file('foto')->store('areas-destino', 'public');
            }

            $area = catalogo_areas_destino::updateOrCreate(
                ['id' => $request->id],
                $data
            );

            if (auth::check() && in_array(auth::user()->role->nombre, ['Super_admin', 'Administrador_Seguridad'], true)) {
                sitio_renta::updateOrCreate(
                    ['area_destino_id' => $area->id],
                    [
                        'costo' => $request->input('costo', 0),
                        'tipo' => $request->input('tipo_renta', 'mensual'),
                    ]
                );

                if ($request->tipo === 'CASA_DEPARTAMENTO' && $request->filled('inquilino_id')) {
                    sitio_inquilino::updateOrCreate(
                        ['area_destino_id' => $area->id],
                        [
                            'inquilino_id' => $request->inquilino_id,
                            'dia_pago_vencimiento' => $request->input('dia_pago_vencimiento'),
                            'activo' => true,
                        ]
                    );
                } else {
                    sitio_inquilino::where('area_destino_id', $area->id)->delete();
                }
            }

            return response()->json($area->load(['renta', 'inquilinoAsignado']));
        } catch (ValidationException $e) {
            return response()->json([
                'message' => 'Error de validacion.',
                'errors' => $e->errors(),
            ], 422);
        } catch (Throwable $e) {
            Log::error('Error al guardar area de destino', [
                'request' => $request->all(),
                'exception' => $e->getMessage(),
            ]);

            return response()->json([
                'message' => 'No se pudo guardar el area de destino.',
                'error' => 'server_error',
                'debug_details' => config('app.debug') ? $e->getMessage() : null,
            ], 500);
        }
    }

}
