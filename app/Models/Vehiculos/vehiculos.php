<?php

namespace App\Models\Vehiculos;

use App\Http\Controllers\Catalogos\CatalogoEmpresasController;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use App\Models\Catalogos\catalogo_empresas;
use App\Traits\Auditable;

class vehiculos extends Model
{
    use Auditable; // Activar
    use HasFactory;

    protected $table = 'vehiculos';

    protected $fillable = ['placa', 'marca', 'modelo', 'color', 'empresa_id', 'activo'];

    protected $casts = [
        'activo' => 'boolean',
    ];

    public function empresa()
    {
        return $this->belongsTo(catalogo_empresas::class, 'empresa_id');
    }

    protected static function newFactory()
    {
        return \Database\Factories\VehiculosFactory::new();
    }
}
