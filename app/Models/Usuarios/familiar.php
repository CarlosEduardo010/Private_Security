<?php

namespace App\Models\Usuarios;


use Illuminate\Database\Eloquent\Model;

class familiar extends Model
{
    protected $table = 'familiares';
    protected $fillable = ['user_id', 'nombre', 'apellido', 'telefono', 'qr'];

    public function inquilino()
    {
        return $this->belongsTo(User::class, 'user_id');
    }
}
