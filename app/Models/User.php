<?php

namespace App\Models;

use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;

class User extends Authenticatable
{
    public const ROL_ADMINISTRADOR = 'admin';
    public const ROL_ADMINISTRADOR_LEGACY = 'administrador';
    public const ROL_CONSULTOR = 'consultor';

    /** @use HasFactory<UserFactory> */
    use HasApiTokens, HasFactory, Notifiable;

    protected $fillable = [
        'name',
        'email',
        'password',
        'rol',
    ];

    protected $hidden = [
        'password',
        'remember_token',
        'google2fa_secret',
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'google2fa_enabled' => 'boolean',
            'google2fa_confirmed_at' => 'datetime',
        ];
    }

    public function proyectosComoFront(): HasMany
    {
        return $this->hasMany(Proyecto::class, 'consultor_front_id');
    }

    public function proyectosComoBack(): BelongsToMany
    {
        return $this->belongsToMany(
            Proyecto::class,
            'proyecto_consultores_back',
            'usuario_id',
            'proyecto_id'
        )->withTimestamps();
    }

    public function actividadesAsignadas(): HasMany
    {
        return $this->hasMany(Actividad::class, 'responsable_id');
    }

    /** Un usuario solo es administrador si tiene uno de los valores admitidos. */
    public function esAdministrador(): bool
    {
        return in_array($this->rol, [
            self::ROL_ADMINISTRADOR,
            self::ROL_ADMINISTRADOR_LEGACY,
        ], true);
    }

    public function esConsultor(): bool
    {
        return $this->rol === self::ROL_CONSULTOR;
    }

    /**
     * Proyectos que puede consultar un usuario.
     * Admin: todos. Consultor: Front asignado, miembro del equipo Back o tiene una actividad/fase
     * asignada. La visibilidad del proyecto NO concede acceso a tareas ajenas.
     */
    public function proyectosVisiblesQuery(): Builder
    {
        $query = Proyecto::query();

        if ($this->esAdministrador()) {
            return $query;
        }

        return $query->where(function (Builder $builder) {
            $builder->where('consultor_front_id', $this->getKey())
                ->orWhereHas('consultoresBack', function (Builder $backQuery) {
                    $backQuery->whereKey($this->getKey());
                })
                ->orWhereHas('actividades', function (Builder $actividadQuery) {
                    $actividadQuery->where('responsable_id', $this->getKey());
                });
        });
    }

    /** Actividades/fases visibles. Los consultores solo consultan las asignadas. */
    public function actividadesVisiblesQuery(): Builder
    {
        $query = Actividad::query();

        if ($this->esAdministrador()) {
            return $query;
        }

        return $query->where('responsable_id', $this->getKey());
    }

    /** Ciclos visibles cuando el usuario tiene al menos una fase asignada. */
    public function ciclosVisiblesQuery(): Builder
    {
        $query = CicloProyecto::query();

        if ($this->esAdministrador()) {
            return $query;
        }

        return $query->whereHas('actividades', function (Builder $actividadQuery) {
            $actividadQuery->where('responsable_id', $this->getKey());
        });
    }

    public function puedeVerProyecto(Proyecto $proyecto): bool
    {
        return $this->esAdministrador()
            || $this->proyectosVisiblesQuery()->whereKey($proyecto->getKey())->exists();
    }

    public function puedeVerActividad(Actividad $actividad): bool
    {
        return $this->esAdministrador()
            || (int) $actividad->responsable_id === (int) $this->getKey();
    }

    /** Empresas vinculadas a proyectos visibles para el usuario. */
    public function empresasVisiblesQuery(): Builder
    {
        $query = Empresa::query();

        if ($this->esAdministrador()) {
            return $query;
        }

        return $query->whereIn('id', $this->proyectosVisiblesQuery()->select('empresa_id')->distinct());
    }

    /**
     * Los datos de contacto de clientes solo son visibles para Admin y Front.
     * Los Back trabajan con la información técnica del proyecto, no con el cliente.
     */
    public function clientesVisiblesQuery(): Builder
    {
        $query = Cliente::query();

        if ($this->esAdministrador()) {
            return $query;
        }

        return $query->whereIn(
            'empresa_id',
            $this->proyectosComoFront()->select('empresa_id')->distinct()
        );
    }

    public function puedeVerEmpresa(Empresa $empresa): bool
    {
        return $this->esAdministrador()
            || $this->empresasVisiblesQuery()->whereKey($empresa->getKey())->exists();
    }

    public function puedeVerCliente(Cliente $cliente): bool
    {
        return $this->esAdministrador()
            || $this->clientesVisiblesQuery()->whereKey($cliente->getKey())->exists();
    }

    public function puedeVerContactosEmpresa(int $empresaId): bool
    {
        return $this->esAdministrador()
            || $this->proyectosComoFront()->where('empresa_id', $empresaId)->exists();
    }

}
