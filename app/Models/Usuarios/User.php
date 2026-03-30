<?php

namespace App\Models\Usuarios;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use App\Models\Usuarios\notificaciones;
use App\Models\Usuarios\perfiles_usuario;
use App\Models\Usuarios\Rol;
use App\Models\Usuarios\familiar;
use App\Traits\Auditable;

class User extends Authenticatable
{
    use Auditable; // Activar
    /** @use HasFactory<\Database\Factories\UserFactory> */
    use HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
    'name',
    'email',
    'password',
    'rol_id',
    'telefono',
    'activo',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    public function role()
{
    return $this->belongsTo(Rol::class, 'rol_id');
}
    public function perfilUsuario()
    {
        return $this->hasOne(perfiles_usuario::class, 'user_id');
    }
    public function notificaciones()
{
    return $this->hasMany(notificaciones::class, 'user_id');
}
  public function perfil()
{
    // Usamos el nombre exacto de tu modelo y tabla
    return $this->hasOne(perfiles_usuario::class, 'user_id');
}

public function familiares()
{
    return $this->hasMany(familiar::class, 'user_id');
}
}
