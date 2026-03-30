<?php

namespace App\Models\Condominios_Accesos;

use App\Models\Condominios_Accesos\puntos_acceso;
use App\Models\Condominios_Accesos\turnos;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use App\Models\Usuarios\User;
use App\Traits\Auditable;


class asignaciones_turno extends Model
{
    use Auditable; // Activar
    protected $table = 'asignaciones_turno';

    protected $fillable = [
        'turno_id',
        'user_id',
        'punto_acceso_id',
        'fecha',
        'rol_operativo',
    ];

    public function turno()
    {
        return $this->belongsTo(turnos::class, 'turno_id');
    }
    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }
    public function puntoAcceso()
    {
        return $this->belongsTo(puntos_acceso::class, 'punto_acceso_id');
    }
}
