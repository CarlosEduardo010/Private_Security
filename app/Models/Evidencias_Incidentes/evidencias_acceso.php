<?php

namespace App\Models\Evidencias_Incidentes;

use Illuminate\Database\Eloquent\Model;


class evidencias_acceso extends Model
{
    protected $table = 'evidencias_acceso';
    protected $fillable = [
        'ref_id', 'tipo_ref', 'ruta', 'descripcion'
    ];

    // Relación con el incidente al que pertenece la evidencia
    public function incidente() {
        return $this->belongsTo(incidentes::class, 'ref_id');
    }

}
