<?php

namespace App\Models\Catalogos;

use Illuminate\Database\Eloquent\Model;

class catalogo_tipos_identificacion extends Model
{
    protected $table = 'catalogo_tipos_identificacion';

    protected $fillable = [
        'nombre',
        'activo',
    ];

    // Casteamos 'activo' a booleano para que Alpine.js lo lea bien
    protected $casts = [
        'activo' => 'boolean',
    ];
}
