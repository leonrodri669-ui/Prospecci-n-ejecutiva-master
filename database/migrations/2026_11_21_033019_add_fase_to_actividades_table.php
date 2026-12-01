<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('actividades', function (Blueprint $table) {

            $table->string('fase', 20)
                ->nullable()
                ->after('ciclo_proyecto_id');

            $table->index(
                ['ciclo_proyecto_id', 'fase'],
                'actividades_ciclo_fase_idx'
            );
        });
    }

    public function down(): void
    {
        Schema::table('actividades', function (Blueprint $table) {

            $table->dropIndex('actividades_ciclo_fase_idx');

            $table->dropColumn('fase');
        });
    }
};
