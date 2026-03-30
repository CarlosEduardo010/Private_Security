<?php

namespace App\Models\Calendario;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Schema;

class evento extends Model
{
    protected $table = 'eventos';

    protected $fillable = [
        'calendario_id',
        'titulo',
        'descripcion',
        'fecha_inicio',
        'fecha_fin',
        'es_dia_completo',
        'ubicacion',
        'etiqueta',
        'color_etiqueta',
        'es_publico',
    ];

    protected $casts = [
        'fecha_inicio' => 'datetime',
        'fecha_fin' => 'datetime',
        'es_dia_completo' => 'boolean',
        'es_publico' => 'boolean',
    ];

    public function calendario()
    {
        return $this->belongsTo(calendario::class);
    }

    /**
     * Determina color por etiqueta si no llega color personalizado.
     */
    public static function getColorPorEtiqueta($etiqueta)
    {
        return match ($etiqueta) {
            'pago' => '#3b82f6',
            'mantenimiento' => '#ef4444',
            'reserva' => '#10b981',
            default => '#6366f1',
        };
    }

    // Scope: habitante ve sus eventos y, si existe, tambien publicos.
    public function scopeVisiblesParaHabitante($query)
    {
        return $query->where(function ($q) {
            $q->whereHas('calendario', function ($subQ) {
                $subQ->where('user_id', Auth::id());
            });

            if (Schema::hasColumn('eventos', 'es_publico')) {
                $q->orWhere('es_publico', true);
            }
        });
    }
}
