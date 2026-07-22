<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Usuario extends Model
{
    protected $table = 'USUARIO';

    protected $primaryKey = 'documento';

    public $incrementing = false;

    protected $keyType = 'int';

    public $timestamps = false;

    protected $fillable = [
        'documento',
        'nombre',
        'correo',
        'telefono',
        'contraseña',
        'rol_id',
        'estado'
    ];
}