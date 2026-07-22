<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AporteGrupal extends Model
{
    protected $table = 'aporte_grupal';
    protected $primaryKey = 'id_aporte';
    public $timestamps = false;
    protected $fillable = [
        'id_grupo',
        'documento',
        'monto',
        'fecha',
    ];
}
