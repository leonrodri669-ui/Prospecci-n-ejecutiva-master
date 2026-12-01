<?php

namespace Tests\Feature;

use App\Models\Actividad;
use App\Models\Proyecto;
use App\Models\TipoActividad;
use App\Models\User;
use App\Notifications\NotificacionSistema;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Laravel\Sanctum\Sanctum;
use Tests\TestCase;

class NotificacionesAutomaticasTest extends TestCase
{
    use RefreshDatabase;

    public function test_al_registrar_actividad_se_notifica_solo_a_consultores_asignados_y_administradores(): void
    {
        $consultorFront = User::factory()->create();
        $consultorBack = User::factory()->create();
        $administrador = User::factory()->create([
            'rol' => User::ROL_ADMINISTRADOR,
        ]);
        $usuarioAjeno = User::factory()->create();

        $proyecto = Proyecto::factory()->create([
            'consultor_front_id' => $consultorFront->id,
            'consultor_back_id' => $consultorBack->id,
        ]);

        $tipoActividad = TipoActividad::factory()->create();

        Sanctum::actingAs($usuarioAjeno);

        $response = $this->postJson('/api/actividades', [
            'proyecto_id' => $proyecto->id,
            'tipo_actividad_id' => $tipoActividad->id,
            'nombre' => 'Actividad de prueba de notificaciones',
            'descripcion' => 'Registro de actividad manual.',
            'prioridad' => 'Media',
            'estado' => 'Pendiente',
            'porcentaje' => 0,
        ]);

        $response->assertCreated();

        $this->assertDatabaseCount('notifications', 3);

        foreach ([$consultorFront, $consultorBack, $administrador] as $destinatario) {
            $this->assertDatabaseHas('notifications', [
                'notifiable_type' => User::class,
                'notifiable_id' => $destinatario->id,
                'type' => NotificacionSistema::class,
            ]);
        }

        $this->assertDatabaseMissing('notifications', [
            'notifiable_type' => User::class,
            'notifiable_id' => $usuarioAjeno->id,
        ]);
    }

    public function test_completar_una_actividad_notifica_una_sola_vez_por_transicion(): void
    {
        $consultor = User::factory()->create();
        $administrador = User::factory()->create([
            'rol' => User::ROL_ADMINISTRADOR,
        ]);

        $proyecto = Proyecto::factory()->create([
            'consultor_front_id' => $consultor->id,
            'consultor_back_id' => $consultor->id,
        ]);

        $tipoActividad = TipoActividad::factory()->create();
        $actividad = Actividad::factory()->create([
            'proyecto_id' => $proyecto->id,
            'tipo_actividad_id' => $tipoActividad->id,
            'estado' => 'Pendiente',
            'porcentaje' => 0,
            'ciclo_proyecto_id' => null,
        ]);

        Sanctum::actingAs($administrador);

        $datos = [
            'proyecto_id' => $proyecto->id,
            'tipo_actividad_id' => $tipoActividad->id,
            'nombre' => $actividad->nombre,
            'descripcion' => $actividad->descripcion,
            'prioridad' => $actividad->prioridad,
            'estado' => 'Completado',
            'porcentaje' => 100,
        ];

        $this->putJson('/api/actividades/' . $actividad->id, $datos)
            ->assertOk();

        $this->assertDatabaseCount('notifications', 2);

        // Guardar otra vez el mismo estado no debe disparar el mismo evento.
        $this->putJson('/api/actividades/' . $actividad->id, $datos)
            ->assertOk();

        $this->assertDatabaseCount('notifications', 2);
    }

    public function test_un_usuario_asignado_como_front_back_y_administrador_recibe_un_solo_aviso(): void
    {
        $usuario = User::factory()->create([
            'rol' => User::ROL_ADMINISTRADOR,
        ]);
        $actor = User::factory()->create();

        $proyecto = Proyecto::factory()->create([
            'consultor_front_id' => $usuario->id,
            'consultor_back_id' => $usuario->id,
        ]);

        $tipoActividad = TipoActividad::factory()->create();

        Sanctum::actingAs($actor);

        $this->postJson('/api/actividades', [
            'proyecto_id' => $proyecto->id,
            'tipo_actividad_id' => $tipoActividad->id,
            'nombre' => 'Actividad sin duplicados',
            'prioridad' => 'Baja',
            'estado' => 'Pendiente',
            'porcentaje' => 0,
        ])->assertCreated();

        $this->assertDatabaseCount('notifications', 1);
        $this->assertSame(1, $usuario->notifications()->count());
    }
}
