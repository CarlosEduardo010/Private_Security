<?php

namespace App\Models\Calendario;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Auth;
use App\Models\Usuarios\User;
use App\Models\Calendario\evento;

class calendario extends Model
{
    protected $table = 'calendarios';

    protected $fillable = [
        'user_id',
        'nombre',
        'color',
        'zona_horaria',
        'es_primario'
    ];

    // Relación: Un calendario pertenece a un habitante/admin
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    // Relación: Un calendario tiene muchos eventos (pagos, avisos, etc)
    public function eventos()
    {
        return $this->hasMany(evento::class);
    }

    // Scope para obtener el calendario principal del usuario logueado
    public function scopePrincipal($query)
    {
        return $query->where('user_id', Auth::id())->where('es_primario', true);
    }
}