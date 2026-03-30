<?php

namespace App\Http\Controllers\Catalogos;
use App\Http\Controllers\Controller;
use App\Models\Catalogos\catalogo_tipos_identificacion;
use Illuminate\Http\Request;

class CatalogoTiposIdentificacionController extends Controller
{
   public function index()
    {
        $tipos_identificacion = catalogo_tipos_identificacion::orderBy('nombre')->paginate(10)->withQueryString();
        return view('catalogos.tipos_identificacion', compact('tipos_identificacion'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'nombre' => 'required|max:255',
        ]);

        // Si encuentra un registro con ese ID, lo actualiza. Si no, lo crea.
        $tipo = catalogo_tipos_identificacion::updateOrCreate(
            ['id' => $request->id],
            [
                'nombre' => $request->nombre,
                'activo' => $request->activo,
            ]
        );

        return response()->json($tipo);
    }

}
