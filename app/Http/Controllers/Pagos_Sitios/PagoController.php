<?php

namespace App\Http\Controllers\Pagos_Sitios;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class PagoController extends Controller
{
    public function index()
{
    $user = auth::user();
    $query = \App\Models\Pagos_Sitios\pago_sitio::with(['asignacion.area', 'asignacion.inquilino']);

    // Si no es admin, filtrar solo sus pagos
    if (!in_array($user->role->nombre, ['Super_admin', 'Administrador_Seguridad'])) {
        $query->whereHas('asignacion', function($q) use ($user) {
            $q->where('inquilino_id', $user->id);
        });
    }

    $pagos = $query->orderByDesc('anio_correspondiente')
                   ->orderByDesc('mes_correspondiente')
                   ->paginate(10);

    return view('pagos.index', compact('pagos'));
}

// Método para el Inquilino: Subir comprobante
public function subirComprobante(Request $request, $id)
    {
        $request->validate([
            'comprobante' => 'required|file|mimes:jpg,jpeg,png,pdf|max:2048',
        ]);

        $pago = \App\Models\Pagos_Sitios\pago_sitio::findOrFail($id);

        if ($request->hasFile('comprobante')) {
            // Guardamos físicamente el archivo
            $path = $request->file('comprobante')->store('comprobantes', 'public');
            
            $pago->update([
                'comprobante_path' => $path,
                // Importante: pagado sigue siendo false hasta que el admin lo vea
            ]);

        }

        return back()->with('success', 'Comprobante enviado. En espera de validación por administración.');
    }

    // Método para el Administrador: Validar pago
public function validarPago(Request $request, $id)
    {
        $pago = \App\Models\Pagos_Sitios\pago_sitio::findOrFail($id);
        
        $pago->update([
            'pagado' => true,
            'fecha_pago' => now(),
        ]);

        return back()->with('success', 'El pago ha sido validado y acreditado correctamente.');
    }
    public function revisionAdmin()
    {
        // Solo pagos que tienen archivo subido pero NO están marcados como pagados
        $pagos = \App\Models\Pagos_Sitios\pago_sitio::with(['asignacion.area', 'asignacion.inquilino'])
            ->whereNotNull('comprobante_path')
            ->where('pagado', false)
            ->orderBy('created_at', 'asc')
            ->get();

        return view('pagos.admin_revision', compact('pagos'));
    }
    }
