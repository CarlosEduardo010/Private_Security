<?php

namespace App\Models\Condominios_Accesos;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use App\Models\Usuarios\User;
use App\Models\Catalogos\catalogo_areas_destino;
use App\Models\Condominios_Accesos\puntos_acceso;
use App\Models\Pagos_Sitios\pago_sitio;


class reservaciones_areas extends Model
{
    use HasFactory;

    // Indicamos el nombre exacto de la tabla de la migración
    protected $table = 'reservaciones_areas';

    // Definimos los campos que se pueden llenar masivamente
    protected $fillable = [
        'punto_acceso_id',
        'user_id',
        'area_id',
        'fecha_inicio',
        'fecha_fin',
        'fecha_apartada',
        'estado',
    ];

    // Casteamos la fecha para que Laravel la trate como un objeto Carbon automáticamente
    protected $casts = [
        'fecha_inicio' => 'datetime',
        'fecha_fin' => 'datetime',
        'fecha_apartada' => 'datetime',
    ];

    /**
     * Relación con el Punto de Acceso
     */
    public function puntoAcceso(): BelongsTo
    {
        return $this->belongsTo(puntos_acceso::class, 'punto_acceso_id');
    }

    /**
     * Relación con el Usuario que hizo la reservación
     */
    public function usuario(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    /**
     * Relación con el Área de Destino
     */
    public function area(): BelongsTo
    {
        return $this->belongsTo(catalogo_areas_destino::class, 'area_id');
    }
    public function pago()
{
    // Relacionamos la reservación con el registro de pago
    return $this->hasOne(pago_sitio::class, 'inquilino_id', 'user_id')
                ->latest(); 
}
}
