<?php

namespace App\Models\Pagos_Sitios;

use Illuminate\Database\Eloquent\Model;
use App\Models\Catalogos\catalogo_areas_destino;

class sitio_renta extends Model
{
    protected $table = 'sitio_renta';

    protected $fillable = [
        'area_destino_id',
        'tipo',
        'costo',
    ];

    public function areaDestino()
    {
        return $this->belongsTo(catalogo_areas_destino::class, 'area_destino_id');
    }
}
