<?php

namespace App\Models\Catalogos;

use Illuminate\Database\Eloquent\Model;
use App\Models\Pagos_Sitios\sitio_renta;
use App\Models\Pagos_Sitios\sitio_inquilino;


class catalogo_areas_destino extends Model
{
    protected $table = 'catalogo_areas_destino';

    protected $fillable = [
        'nombre',
        'tipo',
        'foto_path',
        'activo',
    ];

    protected $appends = [
        'foto_url',
    ];

    // Casteamos 'activo' a booleano para que Alpine.js lo lea bien
    protected $casts = [
        'activo' => 'boolean',
    ];

    public function getFotoUrlAttribute(): ?string
    {
        if (!$this->foto_path) {
            return null;
        }

            return asset('storage/' . $this->foto_path);
    }
    // app/Models/Catalogos/catalogo_areas_destino.php
public function renta()
{
    return $this->hasOne(sitio_renta::class, 'area_destino_id');
}
public function inquilinoAsignado()
{
    return $this->hasOne(sitio_inquilino::class, 'area_destino_id');
}
}
