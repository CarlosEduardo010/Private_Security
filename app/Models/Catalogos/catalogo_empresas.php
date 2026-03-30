<?php

namespace App\Models\Catalogos;

use Illuminate\Database\Eloquent\Model;

class catalogo_empresas extends Model
{
    protected $table = 'catalogo_empresas';

    protected $fillable = [
        'nombre',
        'rfc',
        'contacto',
        'activo'
    ];

    // Casteamos 'activo' a booleano para que Alpine.js lo lea bien
    protected $casts = [
        'activo' => 'boolean',
    ];
    public function empresa()
    {
        return $this->belongsTo(catalogo_empresas::class, 'empresa_id');
    }
}
