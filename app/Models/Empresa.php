<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Empresa extends Model
{
    use HasFactory;

    protected $table = 'empresas';

    protected $fillable = [
        'nombre',
        'giro',
        'direccion',
        'telefono',
        'correo',
        'ciudad',
        'estado',
        'pais',
        'observaciones',
        'estatus',
    ];

    protected $casts = [
        'estatus' => 'boolean',
    ];

        public function clientes()
    {
        return $this->hasMany(Cliente::class);
    }

    public function proyectos()
    {
        return $this->hasMany(Proyecto::class);
    }
}