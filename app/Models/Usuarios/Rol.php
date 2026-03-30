<?php

namespace App\Models\Usuarios;

use App\Models\Usuarios\User;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany; // <--- Importante añadir esto

class Rol extends Model
{
    // 1. Indicar el nombre correcto de la tabla en la DB
    protected $table = 'roles';

    protected $fillable = ['nombre', 'descripcion', 'activo'];

    protected $casts = [
        'activo' => 'boolean',
    ];

    // 2. Activar la relación correctamente
    public function users(): HasMany
    {
        // Especificamos 'rol_id' porque así lo nombraste en tu migración de users
        return $this->hasMany(User::class, 'rol_id');
    }
}