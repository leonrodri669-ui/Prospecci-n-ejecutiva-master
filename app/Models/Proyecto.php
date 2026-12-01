<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Proyecto extends Model
{
    use HasFactory;

    protected $table = 'proyectos';

    protected $fillable = [
        'empresa_id',
        'tipo_proyecto_id',
        'consultor_front_id',
        // Se conserva temporalmente para compatibilidad con código anterior.
        'consultor_back_id',
        'nombre',
        'descripcion',
        'complejidad',
        'estado',
        'fecha_inicio',
        'fecha_fin',
    ];

    protected $casts = [
        'fecha_inicio' => 'date',
        'fecha_fin' => 'date',
    ];

    /** Un proyecto pertenece a una empresa. */
    public function empresa(): BelongsTo
    {
        return $this->belongsTo(Empresa::class);
    }

    /** Un proyecto pertenece a un tipo de proyecto. */
    public function tipoProyecto(): BelongsTo
    {
        return $this->belongsTo(TipoProyecto::class);
    }

    /** Un proyecto tiene muchas actividades. */
    public function actividades(): HasMany
    {
        return $this->hasMany(Actividad::class, 'proyecto_id');
    }

    /** Un proyecto tiene muchos ciclos. */
    public function ciclos(): HasMany
    {
        return $this->hasMany(CicloProyecto::class, 'proyecto_id');
    }

    /** Consultor Front responsable principal del proyecto. */
    public function consultorFront(): BelongsTo
    {
        return $this->belongsTo(User::class, 'consultor_front_id');
    }

    /**
     * Relación heredada con un único Back. Se conserva durante la transición
     * para no romper controladores, vistas o servicios todavía no migrados.
     */
    public function consultorBack(): BelongsTo
    {
        return $this->belongsTo(User::class, 'consultor_back_id');
    }

    /**
     * Equipo técnico Back del proyecto (relación muchos a muchos).
     */
    public function consultoresBack(): BelongsToMany
    {
        return $this->belongsToMany(
            User::class,
            'proyecto_consultores_back',
            'proyecto_id',
            'usuario_id'
        )->withTimestamps();
    }

    /** Un proyecto tiene múltiples programaciones. */
    public function programaciones(): HasMany
    {
        return $this->hasMany(ProgramacionProyecto::class, 'proyecto_id');
    }
}
