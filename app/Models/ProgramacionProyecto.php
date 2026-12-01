<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class ProgramacionProyecto extends Model
{
    /**
     * Nombre de la tabla.
     */
    protected $table = 'programaciones_proyecto';

    /**
     * Campos asignables.
     */
    protected $fillable = [
        'proyecto_id',
        'tipo_actividad_id',
        'periodicidad',
        'fecha_inicio',
        'fecha_fin',
        'duracion_planeacion_dias',
        'duracion_ejecucion_dias',
        'duracion_reporte_dias',
        'activo',
        'observaciones',
    ];

    /**
     * Conversiones de atributos.
     */
    protected $casts = [
        'fecha_inicio' => 'date',
        'fecha_fin' => 'date',
        'duracion_planeacion_dias' => 'integer',
        'duracion_ejecucion_dias' => 'integer',
        'duracion_reporte_dias' => 'integer',
        'activo' => 'boolean',
    ];

    /*
    |--------------------------------------------------------------------------
    | Relaciones
    |--------------------------------------------------------------------------
    */

    /**
     * Una programación pertenece a un proyecto.
     */
    public function proyecto(): BelongsTo
    {
        return $this->belongsTo(
            Proyecto::class,
            'proyecto_id'
        );
    }

    /**
     * Una programación tiene un tipo de evaluación.
     */
    public function tipoActividad(): BelongsTo
    {
        return $this->belongsTo(
            TipoActividad::class,
            'tipo_actividad_id'
        );
    }

    /**
     * Una programación genera múltiples ciclos.
     */
    public function ciclos(): HasMany
    {
        return $this->hasMany(
            CicloProyecto::class,
            'programacion_proyecto_id'
        );
    }
}
