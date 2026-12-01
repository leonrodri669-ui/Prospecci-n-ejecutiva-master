<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Relacionar los ciclos con sus programaciones
     * y registrar el año correspondiente.
     */
    public function up(): void
    {
        Schema::table('ciclos_proyecto', function (Blueprint $table) {

            // Programación que genera el ciclo
            $table->foreignId('programacion_proyecto_id')
                ->nullable()
                ->after('proyecto_id')
                ->constrained('programaciones_proyecto')
                ->restrictOnDelete();

            // Año al que pertenece el ciclo
            $table->unsignedSmallInteger('anio')
                ->nullable()
                ->after('numero_ciclo');

            // Evitar ciclos duplicados dentro
            // de una programación y un mismo año
            $table->unique(
                [
                    'programacion_proyecto_id',
                    'anio',
                    'numero_ciclo'
                ],
                'ciclos_programacion_anio_numero_unq'
            );
        });
    }

    /**
     * Revertir los cambios.
     */
    public function down(): void
    {
        Schema::table('ciclos_proyecto', function (Blueprint $table) {

            $table->dropUnique(
                'ciclos_programacion_anio_numero_unq'
            );

            $table->dropForeign(
                ['programacion_proyecto_id']
            );

            $table->dropColumn([
                'programacion_proyecto_id',
                'anio'
            ]);
        });
    }
};
