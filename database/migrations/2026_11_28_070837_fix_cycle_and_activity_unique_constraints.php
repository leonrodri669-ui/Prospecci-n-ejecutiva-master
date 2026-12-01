<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Comprobar si un índice existe en una tabla.
     */
    private function indexExists(
        string $table,
        string $index
    ): bool {

        $result = DB::selectOne(
            'SELECT COUNT(*) AS total
             FROM INFORMATION_SCHEMA.STATISTICS
             WHERE TABLE_SCHEMA = DATABASE()
             AND TABLE_NAME = ?
             AND INDEX_NAME = ?',
            [$table, $index]
        );

        return (int) $result->total > 0;
    }

    /**
     * Corregir índices de ciclos y actividades.
     */
    public function up(): void
    {
        /*
        |--------------------------------------------------------------------------
        | 1. CICLOS_PROYECTO
        |--------------------------------------------------------------------------
        |
        | Eliminar el índice antiguo si todavía existe.
        */

        if ($this->indexExists(
            'ciclos_proyecto',
            'ciclos_proyecto_fecha_unica'
        )) {

            Schema::table('ciclos_proyecto', function (Blueprint $table) {

                $table->dropUnique(
                    'ciclos_proyecto_fecha_unica'
                );

            });
        }

        /*
        |--------------------------------------------------------------------------
        | 2. ACTIVIDADES
        |--------------------------------------------------------------------------
        |
        | Primero crear el nuevo índice único.
        | Este también puede respaldar la FK ciclo_proyecto_id
        | porque dicha columna es la primera del índice.
        */

        if (!$this->indexExists(
            'actividades',
            'actividades_ciclo_fase_unq'
        )) {

            Schema::table('actividades', function (Blueprint $table) {

                $table->unique(
                    ['ciclo_proyecto_id', 'fase'],
                    'actividades_ciclo_fase_unq'
                );

            });
        }

        /*
        |--------------------------------------------------------------------------
        | 3. Eliminar índice anterior de actividades
        |--------------------------------------------------------------------------
        |
        | Ahora existe otro índice que respalda la llave foránea.
        */

        if ($this->indexExists(
            'actividades',
            'actividades_ciclo_fase_idx'
        )) {

            Schema::table('actividades', function (Blueprint $table) {

                $table->dropIndex(
                    'actividades_ciclo_fase_idx'
                );

            });
        }
    }

    /**
     * Revertir los cambios.
     */
    public function down(): void
    {
        /*
        |--------------------------------------------------------------------------
        | 1. Restaurar el índice anterior de actividades
        |--------------------------------------------------------------------------
        |
        | Primero se crea el índice normal y después
        | se elimina el índice único.
        */

        if (!$this->indexExists(
            'actividades',
            'actividades_ciclo_fase_idx'
        )) {

            Schema::table('actividades', function (Blueprint $table) {

                $table->index(
                    ['ciclo_proyecto_id', 'fase'],
                    'actividades_ciclo_fase_idx'
                );

            });
        }

        if ($this->indexExists(
            'actividades',
            'actividades_ciclo_fase_unq'
        )) {

            Schema::table('actividades', function (Blueprint $table) {

                $table->dropUnique(
                    'actividades_ciclo_fase_unq'
                );

            });
        }

        /*
        |--------------------------------------------------------------------------
        | 2. Restaurar índice anterior de ciclos
        |--------------------------------------------------------------------------
        |
        | Puede fallar si los ciclos nuevos contienen
        | fechas duplicadas para el índice anterior.
        */

        if (!$this->indexExists(
            'ciclos_proyecto',
            'ciclos_proyecto_fecha_unica'
        )) {

            Schema::table('ciclos_proyecto', function (Blueprint $table) {

                $table->unique(
                    [
                        'proyecto_id',
                        'tipo_servicio',
                        'fecha_ejecucion_inicio_programada',
                    ],
                    'ciclos_proyecto_fecha_unica'
                );

            });
        }
    }
};
