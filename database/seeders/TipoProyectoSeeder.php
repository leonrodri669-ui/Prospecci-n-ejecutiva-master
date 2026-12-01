<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\TipoProyecto;

class TipoProyectoSeeder extends Seeder
{
    /**
     * Carga los tipos de proyecto del sistema.
     */
    public function run(): void
    {
        $tipos = [
            [
                'nombre' => 'ISO 27001',
                'color' => '#1d4ed8',
                'icono' => 'shield',
                'descripcion' => 'Proyecto relacionado con la implementación, evaluación o auditoría de ISO/IEC 27001.',
            ],
            [
                'nombre' => 'PCI DSS',
                'color' => '#dc2626',
                'icono' => 'credit-card',
                'descripcion' => 'Proyecto relacionado con evaluación, cumplimiento o auditoría de PCI DSS.',
            ],
        ];

        foreach ($tipos as $tipo) {
            TipoProyecto::updateOrCreate(
                ['nombre' => $tipo['nombre']],
                $tipo
            );
        }
    }
}