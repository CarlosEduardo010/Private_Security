<?php

namespace App\Models\Catalogos;

use Illuminate\Database\Eloquent\Model;

class catalogo_motivos_visita extends Model
{
    protected $table = 'catalogo_motivos_visita';

    protected $fillable = [
        'nombre',
        'activo',
    ];

    // Casteamos 'activo' a booleano para que Alpine.js lo lea bien
    protected $casts = [
        'activo' => 'boolean',
    ];
}
