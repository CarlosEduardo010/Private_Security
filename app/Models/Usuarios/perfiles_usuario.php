<?php

namespace App\Models\Usuarios;

use Illuminate\Database\Eloquent\Model;
class perfiles_usuario extends Model
{
    
    protected $table = 'perfiles_usuario';

    protected $fillable = [
        'user_id',
        'foto_url',
        'datos_adicionales',
        'qr',
    ];

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

}
