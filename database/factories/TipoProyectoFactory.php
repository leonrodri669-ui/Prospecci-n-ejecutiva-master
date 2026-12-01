<?php

namespace Database\Factories;

use App\Models\TipoProyecto;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<TipoProyecto>
 */
class TipoProyectoFactory extends Factory
{
    protected $model = TipoProyecto::class;

    public function definition(): array
    {
        return [
            'nombre' => fake()->unique()->randomElement([
                'Consultoría',
                'Auditoría',
                'Pentest',
                'Desarrollo',
                'Implementación',
            ]),
            'color' => '#2563eb',
            'icono' => 'briefcase',
            'descripcion' => fake()->sentence(),
        ];
    }
}