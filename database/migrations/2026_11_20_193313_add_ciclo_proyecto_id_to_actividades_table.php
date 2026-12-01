
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Agregar relación entre actividades y ciclos.
     */
    public function up(): void
    {
        Schema::table('actividades', function (Blueprint $table) {

            $table->foreignId('ciclo_proyecto_id')
                ->nullable()
                ->after('proyecto_id')
                ->constrained('ciclos_proyecto')
                ->nullOnDelete();

        });
    }

    /**
     * Revertir los cambios.
     */
    public function down(): void
    {
        Schema::table('actividades', function (Blueprint $table) {

            $table->dropForeign(
                ['ciclo_proyecto_id']
            );

            $table->dropColumn('ciclo_proyecto_id');

        });
    }
};
