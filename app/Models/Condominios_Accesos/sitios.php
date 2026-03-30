<?php

namespace App\Models\Condominios_Accesos;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class sitios extends Model
{
    use HasFactory;

    protected $table = 'sitios';

    protected $fillable = ['nombre', 'direccion', 'activo'];

    protected $casts = [
        'activo' => 'boolean',
    ];
}
