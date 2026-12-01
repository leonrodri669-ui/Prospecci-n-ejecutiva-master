<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Agrega el responsable individual de cada actividad.
     *
     * Aplica tanto a actividades manuales como a las actividades que
     * representan las fases Planeación, Ejecución y Reporteo de un ciclo.
     * Los registros existentes quedan sin responsable para que el
     * administrador los asigne explícitamente en una etapa posterior.
     */
    public function up(): void
    {
        if (! Schema::hasColumn('actividades', 'responsable_id')) {
            Schema::table('actividades', function (Blueprint $table) {
                $table->foreignId('responsable_id')
                    ->nullable()
                    ->constrained('users')
                    ->nullOnDelete();

                $table->index(
                    'responsable_id',
                    'actividades_responsable_id_idx'
                );
            });
        }
    }

    /**
     * Revierte únicamente la columna de asignación agregada por esta migración.
     */
    public function down(): void
    {
        if (Schema::hasColumn('actividades', 'responsable_id')) {
            Schema::table('actividades', function (Blueprint $table) {
                $table->dropForeign(['responsable_id']);
                $table->dropIndex('actividades_responsable_id_idx');
                $table->dropColumn('responsable_id');
            });
        }
    }
};
