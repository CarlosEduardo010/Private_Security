<?php

namespace App\Models\Visitas_bloqueos;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use App\Models\Catalogos\catalogo_areas_destino;
use App\Models\Usuarios\persona;
use App\Models\Condominios_Accesos\puntos_acceso;
use App\Traits\Auditable;
use App\Models\User;

class visitas extends Model
{
    use Auditable; // Activar
    use HasFactory;

    protected $table = 'visitas';

    protected $fillable = [
        'folio', 'persona_id', 'motivo_id', 'area_destino_id', 
        'autorizacion_id', 'punto_acceso_id', 'guardia_entrada_id', 
        'guardia_salida_id', 'fecha_hora_entrada', 'fecha_hora_salida', 'status', 'observaciones',
        'qr_token', 'valida_desde', 'valida_hasta', 'qr_usado_en', 'recepcionista_id'
    ];

    protected $casts = [
        'fecha_hora_entrada' => 'datetime',
        'fecha_hora_salida' => 'datetime',
        'valida_desde' => 'datetime',
        'valida_hasta' => 'datetime',
    ];

    // Relaciones para el monitor de actividad reciente 
    public function persona()
{
    return $this->belongsTo(persona::class, 'persona_id');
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

    public function recepcionista()
    {
        return $this->belongsTo(User::class, 'recepcionista_id');
    }

    protected static function newFactory()
    {
        return \Database\Factories\VisitasFactory::new();
    }
    
}
