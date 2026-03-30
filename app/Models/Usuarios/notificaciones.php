<?php

namespace App\Models\Usuarios;

use Illuminate\Database\Eloquent\Model;
use App\Models\User;

class notificaciones extends Model
{
    protected $table = 'notificaciones'; // Definir nombre exacto de tu tabla

    protected $fillable = [
        'user_id', 'titulo', 'mensaje', 'data_json', 'leida_at'
    ];

    protected $casts = [
        'data_json' => 'array',      // Convierte el JSON en Array de PHP
        'leida_at' => 'datetime',   // Permite usar Carbon para fechas
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    // Scope para obtener solo las no leídas
    public function scopeNoLeidas($query)
    {
        return $query->whereNull('leida_at');
    }
}
