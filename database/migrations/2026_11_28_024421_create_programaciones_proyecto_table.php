<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Crear tabla de programaciones de evaluaciones.
     */
    public function up(): void
    {
        Schema::create('programaciones_proyecto', function (Blueprint $table) {

            $table->id();

            // Proyecto al que pertenece la programación
            $table->foreignId('proyecto_id')
                ->constrained('proyectos')
                ->cascadeOnDelete();

            // Tipo de evaluación:
            // Escaneo Externo, Escaneo Interno,
            // Pentest Externo o Pentest Interno.
            $table->foreignId('tipo_actividad_id')
                ->constrained('tipos_actividad')
                ->restrictOnDelete();

            // Frecuencia de evaluación:
            // mensual, trimestral o semestral.
            $table->string('periodicidad', 15);

            // Inicio de la primera fase de planeación.
            $table->date('fecha_inicio');

            // Duración de cada fase en días.
            $table->unsignedSmallInteger(
                'duracion_planeacion_dias'
            )->default(7);

            $table->unsignedSmallInteger(
                'duracion_ejecucion_dias'
            )->default(7);

            $table->unsignedSmallInteger(
                'duracion_reporte_dias'
            )->default(7);

            // Estado de la programación.
            $table->boolean('activo')->default(true);

            // Observaciones adicionales.
            $table->text('observaciones')->nullable();

            $table->timestamps();

            // Índices para consultas del cronograma.
            $table->index(
                ['proyecto_id', 'activo'],
                'programaciones_proyecto_activo_idx'
            );

            $table->index(
                'tipo_actividad_id',
                'programaciones_tipo_actividad_idx'
            );

            $table->index(
                'periodicidad',
                'programaciones_periodicidad_idx'
            );
        });
    }

    /**
     * Revertir la migración.
     */
    public function down(): void
    {
        Schema::dropIfExists('programaciones_proyecto');
    }
};
