<?php

namespace Tests\Feature;

use App\Models\Actividad;
use App\Models\CicloProyecto;
use App\Models\ProgramacionProyecto;
use App\Models\Proyecto;
use App\Models\TipoActividad;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class DashboardWeeklySummaryTest extends TestCase
{
    use RefreshDatabase;

    protected function tearDown(): void
    {
        Carbon::setTestNow();
        parent::tearDown();
    }

    public function test_resumen_semanal_cuenta_ciclos_y_actividades_manuales_por_created_at_en_hora_local(): void
    {
        config([
            'app.timezone' => 'UTC',
            'dashboard.timezone' => 'America/Mexico_City',
        ]);

        // Lunes 30/11/2026 a las 10:00 en Ciudad de México.
        Carbon::setTestNow(Carbon::parse('2026-11-30 16:00:00', 'UTC'));

        $usuario = User::factory()->create();
        $proyecto = Proyecto::factory()->create();
        $tipoActividad = TipoActividad::factory()->create();

        $programacion = ProgramacionProyecto::query()->create([
            'proyecto_id' => $proyecto->id,
            'tipo_actividad_id' => $tipoActividad->id,
            'periodicidad' => 'mensual',
            'fecha_inicio' => '2026-11-30',
            'duracion_planeacion_dias' => 7,
            'duracion_ejecucion_dias' => 7,
            'duracion_reporte_dias' => 7,
            'activo' => true,
        ]);

        // Ciclo creado el lunes a las 10:30 hora local (16:30 UTC).
        $ciclo = CicloProyecto::query()->create([
            'proyecto_id' => $proyecto->id,
            'programacion_proyecto_id' => $programacion->id,
            'tipo_servicio' => 'iso27001',
            'numero_ciclo' => 1,
            'anio' => 2026,
            'fecha_ejecucion_inicio_programada' => '2026-12-05',
            'estado' => 'planeado',
        ]);
        $ciclo->forceFill([
            'created_at' => '2026-11-30 16:30:00',
            'updated_at' => '2026-11-30 16:30:00',
        ])->saveQuietly();

        // Actividad manual creada el lunes a las 20:00 hora local (martes 02:00 UTC).
        $manualLunes = Actividad::factory()->create([
            'proyecto_id' => $proyecto->id,
            'tipo_actividad_id' => $tipoActividad->id,
            'ciclo_proyecto_id' => null,
        ]);
        $manualLunes->forceFill([
            'created_at' => '2026-12-01 02:00:00',
            'updated_at' => '2026-12-01 02:00:00',
        ])->saveQuietly();

        // Actividad manual creada el domingo a las 23:30 hora local.
        $manualDomingo = Actividad::factory()->create([
            'proyecto_id' => $proyecto->id,
            'tipo_actividad_id' => $tipoActividad->id,
            'ciclo_proyecto_id' => null,
        ]);
        $manualDomingo->forceFill([
            'created_at' => '2026-12-07 05:30:00',
            'updated_at' => '2026-12-07 05:30:00',
        ])->saveQuietly();

        // Debe quedar fuera: domingo de la semana anterior, 23:30 local.
        $manualSemanaAnterior = Actividad::factory()->create([
            'proyecto_id' => $proyecto->id,
            'tipo_actividad_id' => $tipoActividad->id,
            'ciclo_proyecto_id' => null,
        ]);
        $manualSemanaAnterior->forceFill([
            'created_at' => '2026-11-30 05:30:00',
            'updated_at' => '2026-11-30 05:30:00',
        ])->saveQuietly();

        // Debe quedar fuera: lunes de la semana siguiente, 00:30 local.
        $manualSemanaSiguiente = Actividad::factory()->create([
            'proyecto_id' => $proyecto->id,
            'tipo_actividad_id' => $tipoActividad->id,
            'ciclo_proyecto_id' => null,
        ]);
        $manualSemanaSiguiente->forceFill([
            'created_at' => '2026-12-07 06:30:00',
            'updated_at' => '2026-12-07 06:30:00',
        ])->saveQuietly();

        $response = $this->actingAs($usuario)->get(route('dashboard'));

        $response->assertOk();
        $response->assertViewHas('resumenSemanal', function (array $resumen): bool {
            return $resumen['total'] === 3
                && $resumen['ciclos'] === 1
                && $resumen['manuales'] === 2
                && $resumen['dias']['Lun']['total'] === 2
                && $resumen['dias']['Lun']['ciclos'] === 1
                && $resumen['dias']['Lun']['manuales'] === 1
                && $resumen['dias']['Dom']['total'] === 1
                && $resumen['dias']['Dom']['manuales'] === 1
                && $resumen['inicio']->format('Y-m-d') === '2026-11-30'
                && $resumen['fin']->format('Y-m-d') === '2026-12-06';
        });
    }
}
