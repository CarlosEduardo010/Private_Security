<?php

namespace App\Models\Pagos_Sitios;

use Illuminate\Database\Eloquent\Model;
use App\Models\Usuarios\User;
use App\Models\Pagos_Sitios\sitio_inquilino;
use App\Models\Catalogos\catalogo_areas_destino;

class pago_sitio extends Model
{
    protected $table = 'pago_sitio';

    protected $fillable = [
        'sitio_inquilino_id',
        'monto_pagado',
        'mes_correspondiente',
        'anio_correspondiente',
        'pagado',
        'fecha_pago',
        'comprobante_path', 
    ];

    public function areaDestino()
    {
        return $this->belongsTo(catalogo_areas_destino::class, 'area_destino_id');
    }

    public function inquilino()
    {
        return $this->belongsTo(User::class, 'inquilino_id');
    }

    // app/Models/pago_sitio.php
    public function asignacion()
    {
        // La relación correcta según tu migración
        return $this->belongsTo(sitio_inquilino::class, 'sitio_inquilino_id');
    }
    
}
