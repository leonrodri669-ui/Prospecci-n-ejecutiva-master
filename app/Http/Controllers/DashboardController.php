<?php

namespace App\Http\Controllers;

use App\Models\Actividad;
use App\Models\Cliente;
use App\Models\CicloProyecto;
use App\Models\Empresa;
use App\Models\TipoActividad;
use Carbon\Carbon;
use Carbon\CarbonImmutable;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        $usuario = request()->user();

        // Las consultas base ya aplican el alcance del usuario en el servidor.
        $proyectosQuery = $usuario->proyectosVisiblesQuery();
        $actividadesQuery = $usuario->actividadesVisiblesQuery();
        $ciclosQuery = $usuario->ciclosVisiblesQuery();

        $empresaIds = (clone $proyectosQuery)->select('empresa_id')->distinct();

        $empresas = $usuario->esAdministrador()
            ? Empresa::count()
            : Empresa::whereIn('id', $empresaIds)->count();

        $clientes = $usuario->clientesVisiblesQuery()->count();

        $proyectos = (clone $proyectosQuery)->count();
        $actividadesManuales = (clone $actividadesQuery)->whereNull('ciclo_proyecto_id')->count();
        $totalCiclos = (clone $ciclosQuery)->count();
        $actividades = $actividadesManuales + $totalCiclos;

        /* Resumen semanal: registros creados durante la semana local. */
        $zonaDashboard = (string) config('dashboard.timezone', 'America/Mexico_City');
        $zonaAlmacenamiento = (string) config('app.timezone', 'UTC');
        $ahoraDashboard = CarbonImmutable::now($zonaDashboard);
        $inicioSemanaLocal = $ahoraDashboard->startOfWeek(Carbon::MONDAY)->startOfDay();
        $finSemanaExclusivoLocal = $inicioSemanaLocal->addWeek();
        $finSemanaLocal = $finSemanaExclusivoLocal->subDay();
        $inicioSemanaBD = $inicioSemanaLocal->setTimezone($zonaAlmacenamiento)->format('Y-m-d H:i:s');
        $finSemanaBD = $finSemanaExclusivoLocal->setTimezone($zonaAlmacenamiento)->format('Y-m-d H:i:s');

        $diasSemana = [1 => 'Lun', 2 => 'Mar', 3 => 'Mié', 4 => 'Jue', 5 => 'Vie', 6 => 'Sáb', 7 => 'Dom'];
        $resumenSemanal = [
            'inicio' => $inicioSemanaLocal,
            'fin' => $finSemanaLocal,
            'total' => 0,
            'ciclos' => 0,
            'manuales' => 0,
            'dias' => [],
        ];

        foreach ($diasSemana as $numeroDia => $nombreDia) {
            $fechaDia = $inicioSemanaLocal->addDays($numeroDia - 1);
            $resumenSemanal['dias'][$nombreDia] = [
                'fecha' => $fechaDia,
                'total' => 0,
                'ciclos' => 0,
                'manuales' => 0,
                'es_hoy' => $fechaDia->isSameDay($ahoraDashboard),
            ];
        }

        $ciclosCreadosSemana = (clone $ciclosQuery)
            ->where('created_at', '>=', $inicioSemanaBD)
            ->where('created_at', '<', $finSemanaBD)
            ->get(['id', 'created_at']);

        $manualesCreadasSemana = (clone $actividadesQuery)
            ->whereNull('ciclo_proyecto_id')
            ->where('created_at', '>=', $inicioSemanaBD)
            ->where('created_at', '<', $finSemanaBD)
            ->get(['id', 'created_at']);

        foreach ($ciclosCreadosSemana as $ciclo) {
            if (!$ciclo->created_at) continue;
            $fechaLocal = CarbonImmutable::parse($ciclo->created_at)->setTimezone($zonaDashboard);
            $nombreDia = $diasSemana[$fechaLocal->isoWeekday()] ?? null;
            if ($nombreDia === null) continue;
            $resumenSemanal['dias'][$nombreDia]['ciclos']++;
            $resumenSemanal['dias'][$nombreDia]['total']++;
            $resumenSemanal['ciclos']++;
            $resumenSemanal['total']++;
        }

        foreach ($manualesCreadasSemana as $actividad) {
            if (!$actividad->created_at) continue;
            $fechaLocal = CarbonImmutable::parse($actividad->created_at)->setTimezone($zonaDashboard);
            $nombreDia = $diasSemana[$fechaLocal->isoWeekday()] ?? null;
            if ($nombreDia === null) continue;
            $resumenSemanal['dias'][$nombreDia]['manuales']++;
            $resumenSemanal['dias'][$nombreDia]['total']++;
            $resumenSemanal['manuales']++;
            $resumenSemanal['total']++;
        }

        /* Estados de proyectos visibles. */
        $conteoProyectos = (clone $proyectosQuery)
            ->select('estado')->selectRaw('COUNT(*) as total')
            ->groupBy('estado')->pluck('total', 'estado');
        $proyectosPlaneacion = (int) $conteoProyectos->get('planeacion', 0);
        $proyectosEjecucion = (int) $conteoProyectos->get('ejecucion', 0);
        $proyectosFinalizados = (int) $conteoProyectos->get('finalizado', 0);
        $proyectosSuspendidos = (int) $conteoProyectos->get('suspendido', 0);

        /* Estados de ciclos con al menos una fase asignada al usuario. */
        $conteoCiclos = (clone $ciclosQuery)
            ->select('estado')->selectRaw('COUNT(*) as total')
            ->groupBy('estado')->pluck('total', 'estado');
        $ciclosPlaneacion = (int) $conteoCiclos->get('planeado', 0);
        $ciclosEjecucion = (int) $conteoCiclos->get('ejecucion', 0);
        $ciclosFinalizados = (int) $conteoCiclos->get('finalizado', 0);
        $ciclosSuspendidos = (int) $conteoCiclos->get('suspendido', 0);

        /* Conteos por tipo, usando ciclos únicos y actividades manuales propias. */
        $conteosCiclosPorTipo = DB::table('ciclos_proyecto as ciclos')
            ->join('programaciones_proyecto as programaciones', 'programaciones.id', '=', 'ciclos.programacion_proyecto_id')
            ->whereIn('ciclos.id', (clone $ciclosQuery)->select('id'))
            ->select('programaciones.tipo_actividad_id')
            ->selectRaw('COUNT(ciclos.id) as total')
            ->groupBy('programaciones.tipo_actividad_id')
            ->pluck('total', 'tipo_actividad_id');

        $tiposActividad = TipoActividad::query()
            ->withCount([
                'actividades as actividades_manuales_count' => function ($query) use ($usuario) {
                    $query->whereNull('ciclo_proyecto_id');
                    if (!$usuario->esAdministrador()) {
                        $query->where('responsable_id', $usuario->id);
                    }
                },
            ])
            ->orderBy('nombre')->get();

        foreach ($tiposActividad as $tipo) {
            $ciclosAutomaticos = (int) $conteosCiclosPorTipo->get($tipo->id, 0);
            $actividadesManual = (int) $tipo->actividades_manuales_count;
            $tipo->ciclos_automaticos_count = $ciclosAutomaticos;
            $tipo->total_evaluaciones_count = $ciclosAutomaticos + $actividadesManual;
        }

        $actividadesManualesRecientes = (clone $actividadesQuery)
            ->with(['proyecto', 'tipoActividad', 'responsable'])
            ->whereNull('ciclo_proyecto_id')
            ->latest('updated_at')->take(5)->get();

        $ciclosRecientes = (clone $ciclosQuery)
            ->with([
                'proyecto',
                'programacion.tipoActividad',
                'actividades' => function ($query) use ($usuario) {
                    if (!$usuario->esAdministrador()) {
                        $query->where('responsable_id', $usuario->id);
                    }
                    $query->select(['id', 'ciclo_proyecto_id', 'responsable_id', 'fase', 'porcentaje', 'updated_at']);
                },
            ])
            ->latest('updated_at')->take(10)->get();

        $elementosRecientes = collect();

        foreach ($ciclosRecientes as $ciclo) {
            $fases = $ciclo->actividades;
            $avanceGlobal = $fases->isNotEmpty() ? round((float) $fases->avg('porcentaje'), 1) : 0;
            $fasesCompletadas = $fases->where('porcentaje', 100)->count();
            $tipoEvaluacion = $ciclo->programacion?->tipoActividad?->nombre ?? ucfirst($ciclo->tipo_servicio ?? 'Evaluación');
            $periodicidad = strtolower((string) $ciclo->programacion?->periodicidad);
            $prefijo = match ($periodicidad) {
                'mensual' => 'M', 'trimestral' => 'Q', 'semestral' => 'S', default => 'C',
            };
            $fechaReciente = $ciclo->updated_at ?? $ciclo->created_at;

            foreach ($fases as $fase) {
                if ($fase->updated_at && (!$fechaReciente || $fase->updated_at->greaterThan($fechaReciente))) {
                    $fechaReciente = $fase->updated_at;
                }
            }

            $estadoTexto = match ($ciclo->estado) {
                'planeado' => 'Planeación', 'ejecucion' => 'En ejecución',
                'suspendido' => 'Suspendido', 'finalizado' => 'Finalizado', default => 'Sin estado',
            };

            $elementosRecientes->push([
                'tipo' => 'ciclo',
                'titulo' => $prefijo . $ciclo->numero_ciclo . ' · ' . $tipoEvaluacion,
                'proyecto' => $ciclo->proyecto?->nombre ?? 'Sin proyecto',
                'tipo_actividad' => $tipoEvaluacion,
                'estado' => $ciclo->estado,
                'estado_texto' => $estadoTexto,
                'avance' => $avanceGlobal,
                'fases_completadas' => $fasesCompletadas,
                'total_fases' => $fases->count(),
                'fecha' => $fechaReciente,
            ]);
        }

        foreach ($actividadesManualesRecientes as $actividad) {
            $elementosRecientes->push([
                'tipo' => 'manual',
                'titulo' => $actividad->nombre,
                'proyecto' => $actividad->proyecto?->nombre ?? 'Sin proyecto',
                'tipo_actividad' => $actividad->tipoActividad?->nombre ?? 'Sin tipo',
                'estado' => $actividad->estado,
                'estado_texto' => $actividad->estado ?? 'Sin estado',
                'avance' => (int) $actividad->porcentaje,
                'fases_completadas' => null,
                'total_fases' => null,
                'fecha' => $actividad->updated_at ?? $actividad->created_at,
            ]);
        }

        $actividadesRecientes = $elementosRecientes
            ->sortByDesc(fn ($elemento) => $elemento['fecha']?->timestamp ?? 0)
            ->take(5)->values();

        return view('dashboard', compact(
            'empresas', 'clientes', 'proyectos', 'actividades',
            'proyectosPlaneacion', 'proyectosEjecucion', 'proyectosFinalizados', 'proyectosSuspendidos',
            'ciclosPlaneacion', 'ciclosEjecucion', 'ciclosFinalizados', 'ciclosSuspendidos', 'totalCiclos',
            'tiposActividad', 'actividadesRecientes', 'resumenSemanal'
        ));
    }
}
