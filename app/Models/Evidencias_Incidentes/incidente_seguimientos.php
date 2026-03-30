<?php

namespace App\Models\Evidencias_Incidentes;

use Illuminate\Database\Eloquent\Model;
use App\Models\Evidencias_Incidentes\incidentes;
use App\Models\Usuarios\User;
class incidente_seguimientos extends Model
{
    protected $table = 'incidente_seguimientos';
    protected $fillable = [
        'incidente_id',
        'usuario_id',
        'nota'
    ];

    // Relación con el incidente al que pertenece el seguimiento
    public function incidente() {
        return $this->belongsTo(incidentes::class);
    }

    // Relación con el usuario que realizó el seguimiento
    public function realizadoPor() {
        return $this->belongsTo(User::class, 'realizado_por_id');
    }
    public function usuario()
    {
        return $this->belongsTo(User::class, 'usuario_id');
    }
}
