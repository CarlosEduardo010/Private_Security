<?php

namespace App\Models\Condominios_Accesos;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use App\Models\Condominios_Accesos\sitios;
use App\Traits\Auditable;

class puntos_acceso extends Model
{
    use Auditable; // Activar
    use HasFactory;

    protected $table = 'puntos_accesos';

    protected $fillable = ['nombre', 'sitio_id', 'tipo', 'activo', 'ubicacion_desc'];

    protected $casts = [
        'activo' => 'boolean',
    ];

    public function sitio()
    {
        return $this->belongsTo(sitios::class, 'sitio_id');
    }
}
