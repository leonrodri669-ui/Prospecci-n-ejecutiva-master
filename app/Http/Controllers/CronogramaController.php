<?php

namespace App\Http\Controllers;

use App\Models\Actividad;
use App\Models\Empresa;
use App\Models\Proyecto;
use App\Models\TipoActividad;
use Carbon\Carbon;
use Illuminate\Http\Request;

class CronogramaController extends Controller
{
    public function index(Request $request)
    {
        $usuario = $request->user();

        $estadosCiclo = [
            'ciclo_planeado' => 'planeado',
            'ciclo_ejecucion' => 'ejecucion',
            'ciclo_suspendido' => 'suspendido',
            'ciclo_finalizado' => 'finalizado',
        ];
        $estadosManuales = [
            'manual_pendiente' => ['Pendiente'],
            'manual_en_progreso' => ['En progreso', 'En ejecución'],
            'manual_completado' => ['Completado'],
            'manual_cancelado' => ['Cancelado'],
        ];

        $filtros = $request->validate([
            'mes' => ['nullable', 'date_format:Y-m'],
            'empresa_id' => ['nullable', 'integer', 'exists:empresas,id'],
            'proyecto_id' => ['nullable', 'integer', 'exists:proyectos,id'],
            'tipo_actividad_id' => ['nullable', 'integer', 'exists:tipos_actividad,id'],
            'tipo_registro' => ['nullable', 'in:automaticas,manuales'],
            'estado' => ['nullable', 'in:' . implode(',', array_merge(array_keys($estadosCiclo), array_keys($estadosManuales)))],
        ]);

        $mes = $filtros['mes'] ?? now()->format('Y-m');
        $fecha = Carbon::createFromFormat('!Y-m', $mes)->startOfMonth();
        $inicioCalendario = $fecha->copy()->startOfWeek(Carbon::MONDAY);
        $finCalendario = $fecha->copy()->endOfMonth()->endOfWeek(Carbon::SUNDAY);

        // El servidor limita el cronograma a las fases/actividades asignadas.
        $consulta = $usuario->actividadesVisiblesQuery()
            ->with([
                'proyecto.empresa',
                'proyecto.tipoProyecto',
                'tipoActividad',
                'responsable',
                'ciclo.programacion.tipoActividad',
            ])
            ->whereDate('fecha_inicio', '<=', $finCalendario)
            ->where(function ($query) use ($inicioCalendario) {
                $query->whereNull('fecha_fin')->orWhereDate('fecha_fin', '>=', $inicioCalendario);
            });

        $consulta->when($filtros['empresa_id'] ?? null, function ($query, $empresaId) {
            $query->whereHas('proyecto', fn ($proyectoQuery) => $proyectoQuery->where('empresa_id', $empresaId));
        });
        $consulta->when($filtros['proyecto_id'] ?? null, fn ($query, $proyectoId) => $query->where('proyecto_id', $proyectoId));
        $consulta->when($filtros['tipo_actividad_id'] ?? null, fn ($query, $tipoId) => $query->where('tipo_actividad_id', $tipoId));

        $consulta->when($filtros['tipo_registro'] ?? null, function ($query, $tipoRegistro) {
            if ($tipoRegistro === 'automaticas') {
                $query->whereNotNull('ciclo_proyecto_id');
            } elseif ($tipoRegistro === 'manuales') {
                $query->whereNull('ciclo_proyecto_id');
            }
        });

        $consulta->when($filtros['estado'] ?? null, function ($query, $estado) use ($estadosCiclo, $estadosManuales) {
            if (array_key_exists($estado, $estadosCiclo)) {
                $estadoCiclo = $estadosCiclo[$estado];
                $query->whereNotNull('ciclo_proyecto_id')
                    ->whereHas('ciclo', fn ($cicloQuery) => $cicloQuery->where('estado', $estadoCiclo));
                return;
            }
            if (array_key_exists($estado, $estadosManuales)) {
                $query->whereNull('ciclo_proyecto_id')->whereIn('estado', $estadosManuales[$estado]);
            }
        });

        $actividades = $consulta->orderBy('fecha_inicio')->orderBy('id')->get();

        $empresaIds = $usuario->proyectosVisiblesQuery()->select('empresa_id')->distinct();
        $empresas = Empresa::query()
            ->when(!$usuario->esAdministrador(), fn ($query) => $query->whereIn('id', $empresaIds))
            ->orderBy('nombre')->get(['id', 'nombre']);

        $proyectos = $usuario->proyectosVisiblesQuery()
            ->with('empresa')->orderBy('nombre')->get(['id', 'empresa_id', 'nombre']);

        $tiposActividad = TipoActividad::orderBy('nombre')->get(['id', 'nombre']);

        $opcionesEstado = [
            'ciclos' => [
                ['value' => 'ciclo_planeado', 'label' => 'Planeado'],
                ['value' => 'ciclo_ejecucion', 'label' => 'En ejecución'],
                ['value' => 'ciclo_suspendido', 'label' => 'Suspendido'],
                ['value' => 'ciclo_finalizado', 'label' => 'Finalizado'],
            ],
            'manuales' => [
                ['value' => 'manual_pendiente', 'label' => 'Pendiente'],
                ['value' => 'manual_en_progreso', 'label' => 'En progreso / En ejecución'],
                ['value' => 'manual_completado', 'label' => 'Completado'],
                ['value' => 'manual_cancelado', 'label' => 'Cancelado'],
            ],
        ];

        return view('cronograma.index', compact(
            'fecha', 'inicioCalendario', 'finCalendario', 'actividades',
            'empresas', 'proyectos', 'tiposActividad', 'opcionesEstado', 'filtros'
        ));
    }
}
