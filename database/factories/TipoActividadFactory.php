<?php

namespace Database\Factories;

use App\Models\TipoActividad;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<TipoActividad>
 */
class TipoActividadFactory extends Factory
{
    protected $model = TipoActividad::class;

    public function definition(): array
    {
        return [
            'nombre' => fake()->unique()->randomElement([
                'Escaneo Externo',
                'Escaneo Interno',
                'Pentest Externo',
                'Pentest Interno',
            ]),
            'color' => '#2563eb',
            'icono' => 'shield',
            'descripcion' => 'Tipo de actividad de ciberseguridad.',
        ];
    }
}