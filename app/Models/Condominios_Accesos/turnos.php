<?php

namespace App\Models\Condominios_Accesos;

use App\Models\Condominios_Accesos\asignaciones_turno;
use App\Traits\Auditable;
use Illuminate\Database\Eloquent\Model;

class turnos extends Model
{
        use Auditable; // Activar

    protected $table = 'turnos';

    protected $fillable = [
        'nombre',
        'hora_inicio',
        'hora_fin',
        'activo',
    ];
    public function asignaciones()
    {
        return $this->hasMany(asignaciones_turno::class, 'turno_id');
    }
}
