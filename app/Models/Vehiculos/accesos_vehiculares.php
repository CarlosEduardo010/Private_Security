<?php

namespace App\Models\Vehiculos;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use App\Models\Usuarios\persona;
use App\Models\Catalogos\catalogo_areas_destino;
use App\Models\Catalogos\catalogo_motivos_visita;
use App\Models\Condominios_Accesos\puntos_acceso;
use App\Models\User;

class accesos_vehiculares extends Model
{
    use HasFactory;

    protected $table = 'accesos_vehiculares';

    protected $fillable = [
        'folio', 'vehiculo_id', 'conductor_persona_id', 'motivo_id', 
        'area_destino_id', 'autorizacion_id', 'punto_acceso_id', 
        'guardia_entrada_id', 'guardia_salida_id', 'fecha_hora_entrada', 
        'fecha_hora_salida', 'status', 'cajon_asignado', 'observaciones'
    ];
    protected $casts = [
    'fecha_hora_entrada' => 'datetime',
    'fecha_hora_salida' => 'datetime',
];

    // Relaciones
    public function conductor()
    {
        return $this->belongsTo(persona::class, 'conductor_persona_id');
    }

    public function vehiculo()
    {
        return $this->belongsTo(vehiculos::class, 'vehiculo_id');
    }
    public function motivo()
    {
        return $this->belongsTo(catalogo_motivos_visita::class, 'motivo_id');
    }

    public function areaDestino()
    {
        return $this->belongsTo(catalogo_areas_destino::class, 'area_destino_id');
    }

    public function puntoAcceso()
    {
        return $this->belongsTo(puntos_acceso::class, 'punto_acceso_id');
    }

    public function guardiaEntrada()
    {
        return $this->belongsTo(User::class, 'guardia_entrada_id');
    }

    public function guardiaSalida()
    {
        return $this->belongsTo(User::class, 'guardia_salida_id');
    }

    protected static function newFactory()
    {
        return \Database\Factories\AccesosVehicularesFactory::new();
    }


}
