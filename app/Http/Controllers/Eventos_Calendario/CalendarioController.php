<?php

namespace App\Http\Controllers\Eventos_Calendario;
use App\Http\Controllers\Controller;
use App\Models\Calendario\calendario;
use Illuminate\Support\Facades\Auth;

class CalendarioController extends Controller{

    public function index()
    {
        // RF-1: Asegurar que el usuario tenga un calendario primario
        $calendario = calendario::firstOrCreate(
            ['user_id' => Auth::id(), 'es_primario' => true],
            ['nombre' => 'Mi Calendario', 'color' => '#0b00d4']
        );

        return view('calendario.index', compact('calendario'));
    }

}
