<?php

namespace Database\Factories;

use App\Models\Cliente;
use App\Models\Empresa;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Cliente>
 */
class ClienteFactory extends Factory
{
    protected $model = Cliente::class;

    public function definition(): array
    {
        return [
            'empresa_id' => Empresa::factory(),
            'nombre' => fake()->name(),
            'puesto' => fake()->jobTitle(),
            'telefono' => fake()->numerify('##########'),
            'correo' => fake()->unique()->safeEmail(),
            'principal' => false,
        ];
    }
}