<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use InvalidArgumentException;
use LogicException;

class Actividad extends Model
{
    use HasFactory;

    protected $table = 'actividades';

    /** Campos asignables. */
    protected $fillable = [
        'proyecto_id',
        'ciclo_proyecto_id',
        'responsable_id',
        'fase',
        'tipo_actividad_id',
        'nombre',
        'descripcion',
        'prioridad',
        'estado',
        'porcentaje',
        'fecha_inicio',
        'fecha_fin',
    ];

    /** Conversiones de atributos. */
    protected $casts = [
        'porcentaje' => 'integer',
        'fecha_inicio' => 'date',
        'fecha_fin' => 'date',
    ];

    /** Una actividad pertenece a un proyecto. */
    public function proyecto(): BelongsTo
    {
        return $this->belongsTo(Proyecto::class);
    }

    /** Una actividad pertenece a un ciclo. */
    public function ciclo(): BelongsTo
    {
        return $this->belongsTo(CicloProyecto::class, 'ciclo_proyecto_id');
    }

    /** Una actividad pertenece a un tipo de actividad. */
    public function tipoActividad(): BelongsTo
    {
        return $this->belongsTo(TipoActividad::class, 'tipo_actividad_id');
    }

    /** Usuario responsable de la actividad o fase automática. */
    public function responsable(): BelongsTo
    {
        return $this->belongsTo(User::class, 'responsable_id');
    }

    /**
     * Actualiza exclusivamente el porcentaje y estado de una fase automática.
     *
     * La validación del ciclo se repite aquí para proteger la regla de negocio
     * aunque este método sea invocado desde otro controlador o servicio.
     */
    public function actualizarAvanceAutomatico(int $porcentaje): void
    {
        if ($this->ciclo_proyecto_id === null) {
            throw new LogicException(
                'El avance automático solamente aplica a actividades vinculadas a un ciclo.'
            );
        }

        if ($porcentaje < 0 || $porcentaje > 100) {
            throw new InvalidArgumentException(
                'El porcentaje debe estar entre 0 y 100.'
            );
        }

        $estado = match (true) {
            $porcentaje === 0 => 'Pendiente',
            $porcentaje === 100 => 'Completado',
            default => 'En progreso',
        };

        // Solo se modifican estos dos campos. Las fechas, fase, descripción,
        // prioridad y relaciones del ciclo permanecen intactas.
        $this->forceFill([
            'porcentaje' => $porcentaje,
            'estado' => $estado,
        ])->save();
    }
}
