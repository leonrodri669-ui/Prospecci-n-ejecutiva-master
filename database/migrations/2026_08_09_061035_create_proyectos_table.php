<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('proyectos', function (Blueprint $table) {
            $table->id();

            $table->foreignId('empresa_id')
                ->constrained('empresas')
                ->cascadeOnDelete();

            $table->foreignId('tipo_proyecto_id')
                ->constrained('tipos_proyecto')
                ->restrictOnDelete();

            $table->foreignId('consultor_front_id')
                ->nullable()
                ->constrained('users')
                ->nullOnDelete();

            $table->foreignId('consultor_back_id')
                ->nullable()
                ->constrained('users')
                ->nullOnDelete();

            $table->string('nombre');
            $table->text('descripcion')->nullable();

            $table->string('complejidad')->nullable();

            $table->string('estado')
                ->default('planeacion');

            $table->date('fecha_inicio')->nullable();
            $table->date('fecha_fin')->nullable();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('proyectos');
    }
};