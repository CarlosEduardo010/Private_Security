<?php

namespace App\Models\Usuarios;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use App\Models\Catalogos\catalogo_empresas;
use \Database\Factories\PersonaFactory;
use App\Models\Usuarios\User;

class persona extends Model
{
    use HasFactory;

    protected $table = 'personas';

    protected $fillable = ['tipo_identificacion_id', 'nombre', 'apellidos', 'empresa_id', 'identificacion_folio','autorizacion_id' ,'activo'];

    protected $casts = [
        'activo' => 'boolean',
    ];

    // Relación: Una persona pertenece a una empresa
    public function empresa()
    {
        return $this->belongsTo(catalogo_empresas::class, 'empresa_id');
    }

    // id usuario guardia que registro la persona
    public function guardiaRegistro()
    {
        return $this->belongsTo(User::class, 'autorizacion_id');
    }

    protected static function newFactory()
    {
        return PersonaFactory::new();
    }
}
