<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Permite asignar varios consultores Back al mismo proyecto.
     *
     * consultor_front_id permanece en proyectos como responsable principal.
     * El antiguo consultor_back_id se conserva por compatibilidad y sus
     * asignaciones actuales se copian a esta nueva relación múltiple.
     */
    public function up(): void
    {
        if (! Schema::hasTable('proyecto_consultores_back')) {
            Schema::create('proyecto_consultores_back', function (Blueprint $table) {
                $table->id();

                $table->foreignId('proyecto_id')
                    ->constrained('proyectos')
                    ->cascadeOnDelete();

                $table->foreignId('usuario_id')
                    ->constrained('users')
                    ->cascadeOnDelete();

                $table->timestamps();

                $table->unique(
                    ['proyecto_id', 'usuario_id'],
                    'proyecto_consultores_back_unico'
                );

                $table->index(
                    ['usuario_id', 'proyecto_id'],
                    'proyecto_consultores_back_usuario_proyecto_idx'
                );
            });
        }

        // Migra el Back único que existía en proyectos hacia la relación
        // múltiple. Se conserva consultor_back_id para no romper todavía
        // el código de la aplicación que será adaptado en la siguiente fase.
        if (Schema::hasColumn('proyectos', 'consultor_back_id')) {
            DB::table('proyectos')
                ->select(['id', 'consultor_back_id'])
                ->whereNotNull('consultor_back_id')
                ->orderBy('id')
                ->chunkById(500, function ($proyectos): void {
                    $ahora = now()->toDateTimeString();

                    $asignaciones = $proyectos
                        ->map(fn ($proyecto) => [
                            'proyecto_id' => $proyecto->id,
                            'usuario_id' => $proyecto->consultor_back_id,
                            'created_at' => $ahora,
                            'updated_at' => $ahora,
                        ])
                        ->all();

                    if ($asignaciones !== []) {
                        DB::table('proyecto_consultores_back')
                            ->insertOrIgnore($asignaciones);
                    }
                }, 'id');
        }
    }

    /**
     * Elimina la relación múltiple. El antiguo consultor_back_id se conserva,
     * por lo que las asignaciones Back originales siguen representadas.
     */
    public function down(): void
    {
        Schema::dropIfExists('proyecto_consultores_back');
    }
};
