<?php

namespace Database\Factories;

use App\Models\Actividad;
use App\Models\Proyecto;
use App\Models\TipoActividad;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Actividad>
 */
class ActividadFactory extends Factory
{
    protected $model = Actividad::class;

    public function definition(): array
    {
        return [
            'proyecto_id' => Proyecto::factory(),
            'tipo_actividad_id' => TipoActividad::factory(),
            'nombre' => fake()->sentence(3),
            'descripcion' => fake()->sentence(),
            'prioridad' => 'Media',
            'estado' => 'Pendiente',
            'porcentaje' => fake()->numberBetween(0, 100),
            'fecha_inicio' => now()->toDateString(),
            'fecha_fin' => now()->addDays(7)->toDateString(),
        ];
    }
}