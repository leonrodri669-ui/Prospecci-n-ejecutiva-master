<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\TipoActividad;

class TipoActividadSeeder extends Seeder
{
    /**
     * Carga los tipos de actividades del sistema.
     */
    public function run(): void
    {
        $tipos = [
            [
                'nombre' => 'Escaneo Externo',
                'color' => '#eab308',
                'icono' => '🌐',
                'descripcion' => 'Escaneo de vulnerabilidades realizado desde el exterior de la organización.',
            ],
            [
                'nombre' => 'Escaneo Interno',
                'color' => '#22c55e',
                'icono' => '🔍',
                'descripcion' => 'Escaneo de vulnerabilidades realizado desde el entorno interno de la organización.',
            ],
            [
                'nombre' => 'Pentest Externo',
                'color' => '#f97316',
                'icono' => '🛡️',
                'descripcion' => 'Prueba de penetración realizada sobre activos expuestos externamente.',
            ],
            [
                'nombre' => 'Pentest Interno',
                'color' => '#ef4444',
                'icono' => '🔐',
                'descripcion' => 'Prueba de penetración realizada desde el entorno interno de la organización.',
            ],
        ];

        foreach ($tipos as $tipo) {
            TipoActividad::updateOrCreate(
                ['nombre' => $tipo['nombre']],
                $tipo
            );
        }
    }
}