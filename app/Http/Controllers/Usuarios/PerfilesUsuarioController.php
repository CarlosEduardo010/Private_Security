<?php

namespace App\Http\Controllers\Usuarios;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;
use App\Http\Controllers\Controller;
use SimpleSoftwareIO\QrCode\Facades\QrCode;

class PerfilesUsuarioController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $perfiles_usuario = \App\Models\Usuarios\perfiles_usuario::all();
        return view('perfiles_usuario.index', compact('perfiles_usuario'));
    }

    public function generarQR(Request $request)
        {
            $user = Auth::user();
            // Creamos un código único para el perfil del inquilino
            $codigoQR = 'INQ-' . $user->id . '-' . bin2hex(random_bytes(4));
            
            $perfil = \App\Models\Usuarios\perfiles_usuario::updateOrCreate(
                ['user_id' => $user->id],
                ['qr' => $codigoQR]
            );

            return back()->with('success', 'Llave digital generada.');
        }

    public function storeFamiliar(Request $request)
    {
        $request->validate([
            'nombre' => 'required|string',
            'apellido' => 'required|string',
        ]);

        $familiar = \App\Models\Usuarios\familiar::create([
            'user_id' => Auth::id(),
            'nombre' => $request->nombre,
            'apellido' => $request->apellido,
            'telefono' => $request->telefono,
            // QR único para el familiar
            'qr' => 'FAM-' . Auth::id() . '-' . Str::random(10)
        ]);

        return back()->with('success', 'Familiar registrado con éxito.');
    }
    public function destroyFamiliar($id)
    {
        $familiar = \App\Models\Usuarios\familiar::where('user_id', Auth::id())->findOrFail($id);
        $familiar->delete();

        return back()->with('success', 'Familiar eliminado correctamente.');
    }

    public function qrImagen(Request $request)
    {
        $request->validate([
            'data' => 'required|string|max:255',
            'size' => 'nullable|integer|min:120|max:1400',
        ]);

        $user = Auth::user();
        $codigo = trim((string) $request->input('data'));
        $size = (int) $request->input('size', 400);

        $codigoPerfil = optional($user->perfil)->qr;
        $esQrFamiliar = $user->familiares()->where('qr', $codigo)->exists();

        abort_unless($codigo === $codigoPerfil || $esQrFamiliar, 403);

        $png = QrCode::format('png')
            ->size($size)
            ->margin(1)
            ->generate($codigo);

        return response($png, 200, ['Content-Type' => 'image/png']);
    }
}
