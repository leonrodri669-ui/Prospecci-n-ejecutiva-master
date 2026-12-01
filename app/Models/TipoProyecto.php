<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TipoProyecto extends Model
{
    use HasFactory;

    protected $table = 'tipos_proyecto';

    protected $fillable = [
        'nombre',
        'color',
        'icono',
        'descripcion',
    ];

    public function proyectos()
    {
        return $this->hasMany(Proyecto::class);
    }
}