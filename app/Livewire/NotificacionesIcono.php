<?php

namespace App\Livewire;

use Livewire\Component;
use App\Models\Usuarios\notificaciones;
use Illuminate\Support\Facades\Auth;

class NotificacionesIcono extends Component
{
    public $conteo = 0;
    public $misNotificaciones = [];

    public function mount()
    {
        $this->actualizarNotificaciones();
    }

    #[\Livewire\Attributes\On('notificacion-nueva')]
    public function actualizarNotificaciones()
    {
        $user = Auth::user();
        if ($user) {
            $this->misNotificaciones = notificaciones::where('user_id', $user->id)
                ->whereNull('leida_at')
                ->orderBy('created_at', 'desc')
                ->take(10)
                ->get();
            
            $this->conteo = notificaciones::where('user_id', $user->id)
                ->whereNull('leida_at')
                ->count();
        }
    }

    public function render()
    {
        return view('livewire.notificaciones-icono');
    }
}
