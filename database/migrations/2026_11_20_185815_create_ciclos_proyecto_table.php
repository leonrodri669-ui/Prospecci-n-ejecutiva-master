
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Crear tabla de ciclos de evaluación.
     */
    public function up(): void
    {
        Schema::create('ciclos_proyecto', function (Blueprint $table) {

            $table->id();

            // Proyecto al que pertenece el ciclo
            $table->foreignId('proyecto_id')
                ->constrained('proyectos')
                ->cascadeOnDelete();

            // Servicio que se está evaluando:
            // asv, pentest, iso27001
            $table->string('tipo_servicio', 20);

            // Número del ciclo:
            // ASV: 1, 2, 3, 4
            // Pentest / ISO: 1, 2
            $table->unsignedTinyInteger('numero_ciclo');

            // Fecha programada de inicio de ejecución
            $table->date('fecha_ejecucion_inicio_programada');

            // Fecha real de inicio de ejecución
            // Será la referencia para calcular el siguiente ciclo
            $table->date('fecha_ejecucion_inicio_real')
                ->nullable();

            // Estado general del ciclo
            $table->string('estado', 20)
                ->default('planeado');

            // Observaciones adicionales
            $table->text('observaciones')
                ->nullable();

            $table->timestamps();

            // Evitar duplicar un ciclo del mismo servicio
            // y proyecto en una misma fecha programada
            $table->unique(
                [
                    'proyecto_id',
                    'tipo_servicio',
                    'fecha_ejecucion_inicio_programada'
                ],
                'ciclos_proyecto_fecha_unica'
            );

            // Índice para consultar ciclos por proyecto y servicio
            $table->index(
                [
                    'proyecto_id',
                    'tipo_servicio',
                    'numero_ciclo'
                ],
                'ciclos_proyecto_consulta_idx'
            );

        });
    }

    /**
     * Revertir la migración.
     */
    public function down(): void
    {
        Schema::dropIfExists('ciclos_proyecto');
    }
};
