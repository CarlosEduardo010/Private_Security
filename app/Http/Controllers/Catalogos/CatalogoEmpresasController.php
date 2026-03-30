<?php

namespace App\Http\Controllers\Catalogos;
use App\Http\Controllers\Controller;
use App\Models\Catalogos\catalogo_empresas;
use Illuminate\Http\Request;

class CatalogoEmpresasController extends Controller
{
    public function index()
    {
        // Usamos el modelo para traer los datos
        $empresas = catalogo_empresas::orderBy('nombre')->paginate(10)->withQueryString();
        return view('catalogos.empresas', compact('empresas'));
    }

    public function store(Request $request)
{
    // El 'id' vendrá vacío en creación y con valor en edición
    $empresa = catalogo_empresas::updateOrCreate(
        ['id' => $request->id],
        [
            'nombre'   => $request->nombre,
            'rfc'      => $request->rfc,
            'contacto' => $request->contacto,
            'activo'   => $request->activo 
        ]
    );

    return response()->json($empresa);

}
}
