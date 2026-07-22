<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\Usuario;
use App\Models\AporteGrupal;

class Grupo extends Model
{
    protected $table = 'grupo';
    protected $primaryKey = 'id_grupo';
    public $timestamps = false;
    protected $fillable = [
        'nombre',
        'descripcion',
        'miembros',
        'meta',
        'fecha_creacion',
    ];

    public function miembros()
    {
        return $this->belongsToMany(Usuario::class, 'grupo_usuario', 'id_grupo', 'documento');
    }

    public function aportes()
    {
        return $this->hasMany(AporteGrupal::class, 'id_grupo');
    }
}
