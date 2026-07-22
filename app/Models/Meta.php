<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Meta extends Model
{
    protected $table = 'meta';
    protected $primaryKey = 'id_meta';
    public $timestamps = false;
    protected $fillable = [
        'documento',
        'nombre',
        'id_inversion',
        'objetivo',
        'fecha_creacion',
    ];
}
