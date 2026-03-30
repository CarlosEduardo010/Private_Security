<?php

namespace App\Models\Visitas_bloqueos;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use App\Models\Usuarios\User;

class bloqueo extends Model
{
    use HasFactory;
    use \App\Traits\Auditable;

    protected $table = 'bloqueos';
    protected $fillable = [
        'sujeto_tipo',
        'identificador',
        'nombre_referencia',
        'motivo',
        'autorizado_por',
        'estatus'
    ];
    public function autorizador()
    {
        return $this->belongsTo(User::class, 'autorizado_por');
    }

    protected static function newFactory()
    {
        return \Database\Factories\BloqueoFactory::new();
    }
}
