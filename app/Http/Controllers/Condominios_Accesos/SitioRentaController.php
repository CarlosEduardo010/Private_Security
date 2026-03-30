<?php

namespace App\Http\Controllers\Condominios_Accesos;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use App\Models\Pagos_Sitios\sitio_renta;

class SitioRentaController extends Controller
{
    public function store(Request $request)
    {
        // Seguridad: Solo el Super Admin puede ejecutar esto
        if (auth::user()->role->nombre !== 'Super_admin') {
            return response()->json(['error' => 'No autorizado'], 403);
        }

        $request->validate([
            'area_destino_id' => 'required|exists:catalogo_areas_destino,id',
            'costo' => 'required|numeric|min:0',
            'tipo' => 'required|in:mensual,dia,hora',
        ]);

        $renta = sitio_renta::updateOrCreate(
            ['area_destino_id' => $request->area_destino_id],
            ['costo' => $request->costo, 'tipo' => $request->tipo]
        );

        return response()->json($renta);
    }
}
