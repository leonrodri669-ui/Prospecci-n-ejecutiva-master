<?php

namespace Database\Factories;

use App\Models\Empresa;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Empresa>
 */
class EmpresaFactory extends Factory
{
    protected $model = Empresa::class;

    public function definition(): array
    {
        return [
            'nombre' => fake()->company(),
            'giro' => fake()->randomElement([
                'Tecnología',
                'Ciberseguridad',
                'Consultoría',
                'Auditoría',
            ]),
            'direccion' => fake()->address(),
            'telefono' => fake()->numerify('##########'),
            'correo' => fake()->unique()->safeEmail(),
            'ciudad' => fake()->city(),
            'estado' => fake()->state(),
            'pais' => 'México',
            'observaciones' => fake()->sentence(),
            'estatus' => true,
        ];
    }
}
