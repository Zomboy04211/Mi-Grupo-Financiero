<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MovimientoFinanciero extends Model
{
    protected $table = 'movimiento_financiero';
    protected $primaryKey = 'id_mov';
    public $timestamps = false;
    protected $fillable = [
        'documento',
        'tipo',
        'categoria_id',
        'monto',
        'fecha',
        'concepto',
    ];

    public function categoria()
    {
        return $this->belongsTo(Categoria::class, 'categoria_id');
    }
}
