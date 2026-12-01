<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Agregar fecha de finalización a la programación.
     */
    public function up(): void
    {
        Schema::table('programaciones_proyecto', function (Blueprint $table) {

            $table->date('fecha_fin')
                ->nullable()
                ->after('fecha_inicio');

        });
    }

    /**
     * Revertir los cambios.
     */
    public function down(): void
    {
        Schema::table('programaciones_proyecto', function (Blueprint $table) {

            $table->dropColumn('fecha_fin');

        });
    }
};
