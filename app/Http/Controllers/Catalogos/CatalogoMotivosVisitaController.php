<?php

namespace App\Http\Controllers\Catalogos;
use App\Http\Controllers\Controller;
use App\Models\Catalogos\catalogo_motivos_visita;
use Illuminate\Http\Request;

class CatalogoMotivosVisitaController extends Controller
{
    public function index()
    {
        $motivos_visita = catalogo_motivos_visita::orderBy('nombre')->paginate(10)->withQueryString();
        return view('catalogos.motivos_visita', compact('motivos_visita'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'nombre' => 'required|max:255',
        ]);

        // Si encuentra un registro con ese ID, lo actualiza. Si no, lo crea.
        $motivo = catalogo_motivos_visita::updateOrCreate(
            ['id' => $request->id],
            [
                'nombre' => $request->nombre,
                'activo' => $request->activo,
            ]
        );

        return response()->json($motivo);
    }
    
}
