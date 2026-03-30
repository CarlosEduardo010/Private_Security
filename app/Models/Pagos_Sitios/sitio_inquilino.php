<?php

namespace App\Models\Pagos_Sitios;

use Illuminate\Database\Eloquent\Model;
use App\Models\Usuarios\User;
use App\Models\Catalogos\catalogo_areas_destino;
class sitio_inquilino extends Model
{
    protected $table = 'sitio_inquilino';

    protected $fillable = [
        'area_destino_id',
        'inquilino_id',
        'dia_pago_vencimiento',
        'fecha_asignacion',
        'activo'
    ];

    public function areaDestino()
    {
        return $this->belongsTo(catalogo_areas_destino::class, 'area_destino_id');
    }

    public function inquilino()
    {
        return $this->belongsTo(User::class, 'inquilino_id');
    }

    // app/Models/sitio_inquilino.php
    public function area() {
        return $this->belongsTo(catalogo_areas_destino::class, 'area_destino_id');
    }
}
