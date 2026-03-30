<?php

namespace App\Traits;

use App\Models\Bitacora\ActivityLog;
use Illuminate\Support\Facades\Auth;

trait Auditable
{
    // Este método se ejecuta automáticamente cuando el modelo inicia
    protected static function bootAuditable()
    {
        static::created(fn($model) => $model->logActivity('created'));
        static::updated(fn($model) => $model->logActivity('updated'));
        static::deleted(fn($model) => $model->logActivity('deleted'));
    }

    protected function logActivity(string $action)
    {
        ActivityLog::create([
            'user_id'     => Auth::id(),
            'punto_acceso_id' => session('punto_acceso_actual'), // <--- Captura el punto desde la sesión
            'action'      => $action,  
            'model'       => get_class($this),
            'model_id'    => $this->id,
            'changes'     => $action === 'updated' ? $this->getDelta() : null,
            'description' => "Acción $action realizada en " . class_basename($this),
            'ip_address'  => request()->ip(), 
            'user_agent'  => request()->userAgent(), 
        ]);
    }

    protected function getDelta(): array
    {
        return [
            'before' => array_intersect_key($this->getOriginal(), $this->getDirty()),
            'after'  => $this->getDirty(),
        ];
    }
}