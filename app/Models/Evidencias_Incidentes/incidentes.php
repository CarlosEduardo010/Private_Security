<?php

namespace App\Models\Evidencias_Incidentes;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use App\Models\Evidencias_Incidentes\incidente_seguimientos;
use App\Models\Evidencias_Incidentes\evidencias_acceso;
use App\Models\User;

class incidentes extends Model
{
    use HasFactory;
    use \App\Traits\Auditable;

    protected $fillable = [
        'folio', 'punto_acceso_id', 'visita_id', 'acceso_vehicular_id', 
        'reportado_por_id', 'tipo', 'prioridad', 'descripcion', 
        'status', 'fecha_hora'
    ];

    protected $casts = [
        'fecha_hora' => 'datetime',
    ];

    /**
     * Relación requerida por el Trait de Auditoría o Vista de Logs
     * El sistema busca "realizadoPor" para saber quién hizo el cambio.
     */
    public function realizadoPor()
    {
        return $this->belongsTo(User::class, 'reportado_por_id');
    }

    /**
     * Relación para mostrar quién reportó el incidente en la tabla principal
     * Cumple con la RN-7 (Responsabilidad).
     */
    public function reportado_por()
    {
        return $this->belongsTo(User::class, 'reportado_por_id');
    }

    /**
     * Relación con el reporte de seguimiento
     */
    public function seguimientos() {
        return $this->hasMany(incidente_seguimientos::class, 'incidente_id');
    }

    /**
     * Relación con evidencias (Fotos)
     */
    public function evidencias() {
    // Especificamos 'evidencias_acceso' como el nombre de la tabla manual
        return $this->hasMany(evidencias_acceso::class, 'ref_id')->where('tipo_ref', 'INCIDENTE');
    }

    protected static function newFactory()
    {
        return \Database\Factories\IncidentesFactory::new();
    }
}
