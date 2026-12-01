<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class CicloProyecto extends Model
{
    protected $table = 'ciclos_proyecto';

    protected $fillable = [
        'proyecto_id',
        'programacion_proyecto_id',
        'tipo_servicio',
        'anio',
        'numero_ciclo',
        'fecha_ejecucion_inicio_programada',
        'fecha_ejecucion_inicio_real',
        'estado',
        'observaciones',
        'responsable_id',
    ];

    protected $casts = [
        'anio' => 'integer',
        'numero_ciclo' => 'integer',
        'fecha_ejecucion_inicio_programada' => 'date',
        'fecha_ejecucion_inicio_real' => 'date',
    ];

    /*
    |--------------------------------------------------------------------------
    | Relaciones
    |--------------------------------------------------------------------------
    */

    /**
     * Un ciclo pertenece a un proyecto.
     */
    public function proyecto(): BelongsTo
    {
        return $this->belongsTo(
            Proyecto::class,
            'proyecto_id'
        );
    }

    /**
     * Un ciclo pertenece a una programación.
     */
    public function programacion(): BelongsTo
    {
        return $this->belongsTo(
            ProgramacionProyecto::class,
            'programacion_proyecto_id'
        );
    }

    /**
     * Un ciclo contiene múltiples actividades.
     */
    public function actividades(): HasMany
    {
        return $this->hasMany(
            Actividad::class,
            'ciclo_proyecto_id'
        );
    }

    /** Responsable único del ciclo; se hereda a Planeación, Ejecución y Reporteo. */
    public function responsable(): BelongsTo
    {
        return $this->belongsTo(User::class, 'responsable_id');
    }
}
