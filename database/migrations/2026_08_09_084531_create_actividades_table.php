<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('actividades', function (Blueprint $table) {
            $table->id();

            // Proyecto al que pertenece la actividad
            $table->foreignId('proyecto_id')
                ->constrained('proyectos')
                ->cascadeOnDelete();

            // Información de la actividad
            $table->string('nombre');
            $table->text('descripcion')->nullable();

            // Clasificación
            $table->foreignId('tipo_actividad_id')
                ->constrained('tipos_actividad')
                ->restrictOnDelete();
            $table->string('prioridad')->default('Media');
            $table->string('estado')->default('Pendiente');

            // Avance
            $table->unsignedTinyInteger('porcentaje')->default(0);

            // Fechas
            $table->date('fecha_inicio')->nullable();
            $table->date('fecha_fin')->nullable();

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('actividades');
    }
};
