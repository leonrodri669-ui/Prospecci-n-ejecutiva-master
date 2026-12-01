<?php

namespace Database\Factories;

use App\Models\Empresa;
use App\Models\Proyecto;
use App\Models\TipoProyecto;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Proyecto>
 */
class ProyectoFactory extends Factory
{
    protected $model = Proyecto::class;

    public function definition(): array
    {
        return [
            'empresa_id' => Empresa::factory(),
            'tipo_proyecto_id' => TipoProyecto::factory(),
            'consultor_front_id' => User::factory(),
            'consultor_back_id' => User::factory(),
            'nombre' => fake()->sentence(3),
            'descripcion' => fake()->paragraph(),
            'complejidad' => fake()->randomElement([
                'baja',
                'media',
                'alta',
            ]),
            'estado' => fake()->randomElement([
                'planeacion',
                'ejecucion',
                'finalizado',
                'suspendido',
            ]),
            'fecha_inicio' => now()->toDateString(),
            'fecha_fin' => now()->addDays(30)->toDateString(),
        ];
    }
}