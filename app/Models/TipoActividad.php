<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TipoActividad extends Model
{
    use HasFactory;

    protected $table = 'tipos_actividad';

    protected $fillable = [
        'nombre',
        'color',
        'icono',
        'descripcion',
    ];

    /*
    |--------------------------------------------------------------------------
    | Relaciones
    |--------------------------------------------------------------------------
    */

    public function actividades()
    {
        return $this->hasMany(Actividad::class, 'tipo_actividad_id');
    }
}