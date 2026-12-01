<?php

namespace Tests\Feature\Api;

use App\Models\Actividad;
use App\Models\Empresa;
use App\Models\Proyecto;
use App\Models\TipoActividad;
use App\Models\TipoProyecto;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Laravel\Sanctum\Sanctum;
use Tests\TestCase;

class ActividadApiTest extends TestCase
{
    use RefreshDatabase;

    /*
    |--------------------------------------------------------------------------
    | Helpers
    |--------------------------------------------------------------------------
    */

    private function autenticar(): User
    {
        $user = User::factory()->create();

        Sanctum::actingAs($user);

        return $user;
    }

    private function crearDependencias(): array
    {
        $empresa = Empresa::factory()->create();

        $tipoProyecto = TipoProyecto::factory()->create();

        $proyecto = Proyecto::factory()->create([
            'empresa_id' => $empresa->id,
            'tipo_proyecto_id' => $tipoProyecto->id,
        ]);

        $tipoActividad = TipoActividad::factory()->create();

        return [
            'empresa' => $empresa,
            'tipoProyecto' => $tipoProyecto,
            'proyecto' => $proyecto,
            'tipoActividad' => $tipoActividad,
        ];
    }

    private function datosActividad(array $dependencias): array
    {
        return [
            'proyecto_id' => $dependencias['proyecto']->id,
            'tipo_actividad_id' => $dependencias['tipoActividad']->id,
            'nombre' => 'Actividad API Test',
            'descripcion' => 'Actividad creada durante pruebas automatizadas.',
            'prioridad' => 'Media',
            'estado' => 'Pendiente',
            'porcentaje' => 25,
            'fecha_inicio' => '2026-08-11',
            'fecha_fin' => '2026-08-20',
        ];
    }

    /*
    |--------------------------------------------------------------------------
    | INDEX
    |--------------------------------------------------------------------------
    */

    public function test_usuario_autenticado_puede_listar_actividades(): void
    {
        $this->autenticar();

        $dependencias = $this->crearDependencias();

        Actividad::factory()->create([
            'proyecto_id' => $dependencias['proyecto']->id,
            'tipo_actividad_id' => $dependencias['tipoActividad']->id,
        ]);

        $response = $this->getJson('/api/actividades');

        $response
            ->assertStatus(200)
            ->assertJsonStructure([
                'message',
                'actividades',
            ]);
    }

    public function test_no_autenticado_no_puede_listar_actividades(): void
    {
        $response = $this->getJson('/api/actividades');

        $response->assertStatus(401);
    }

    /*
    |--------------------------------------------------------------------------
    | STORE
    |--------------------------------------------------------------------------
    */

    public function test_usuario_autenticado_puede_crear_actividad(): void
    {
        $this->autenticar();

        $dependencias = $this->crearDependencias();

        $datos = $this->datosActividad($dependencias);

        $response = $this->postJson('/api/actividades', $datos);

        $response
            ->assertStatus(201)
            ->assertJson([
                'message' => 'Actividad creada correctamente.',
            ])
            ->assertJsonPath(
                'actividad.nombre',
                'Actividad API Test'
            );

        $this->assertDatabaseHas('actividades', [
            'nombre' => 'Actividad API Test',
            'proyecto_id' => $dependencias['proyecto']->id,
            'tipo_actividad_id' => $dependencias['tipoActividad']->id,
        ]);
    }

    public function test_crear_actividad_valida_proyecto(): void
    {
        $this->autenticar();

        $dependencias = $this->crearDependencias();

        $datos = $this->datosActividad($dependencias);

        $datos['proyecto_id'] = 999999;

        $response = $this->postJson('/api/actividades', $datos);

        $response
            ->assertStatus(422)
            ->assertJsonValidationErrors(['proyecto_id']);
    }

    public function test_crear_actividad_valida_tipo_actividad(): void
    {
        $this->autenticar();

        $dependencias = $this->crearDependencias();

        $datos = $this->datosActividad($dependencias);

        $datos['tipo_actividad_id'] = 999999;

        $response = $this->postJson('/api/actividades', $datos);

        $response
            ->assertStatus(422)
            ->assertJsonValidationErrors(['tipo_actividad_id']);
    }

    public function test_crear_actividad_valida_prioridad(): void
    {
        $this->autenticar();

        $dependencias = $this->crearDependencias();

        $datos = $this->datosActividad($dependencias);

        $datos['prioridad'] = 'Urgente';

        $response = $this->postJson('/api/actividades', $datos);

        $response
            ->assertStatus(422)
            ->assertJsonValidationErrors(['prioridad']);
    }

    public function test_crear_actividad_valida_estado(): void
    {
        $this->autenticar();

        $dependencias = $this->crearDependencias();

        $datos = $this->datosActividad($dependencias);

        $datos['estado'] = 'Invalido';

        $response = $this->postJson('/api/actividades', $datos);

        $response
            ->assertStatus(422)
            ->assertJsonValidationErrors(['estado']);
    }

    public function test_crear_actividad_valida_porcentaje(): void
    {
        $this->autenticar();

        $dependencias = $this->crearDependencias();

        $datos = $this->datosActividad($dependencias);

        $datos['porcentaje'] = 150;

        $response = $this->postJson('/api/actividades', $datos);

        $response
            ->assertStatus(422)
            ->assertJsonValidationErrors(['porcentaje']);
    }

    public function test_crear_actividad_valida_fecha_fin(): void
    {
        $this->autenticar();

        $dependencias = $this->crearDependencias();

        $datos = $this->datosActividad($dependencias);

        $datos['fecha_inicio'] = '2026-08-20';
        $datos['fecha_fin'] = '2026-08-10';

        $response = $this->postJson('/api/actividades', $datos);

        $response
            ->assertStatus(422)
            ->assertJsonValidationErrors(['fecha_fin']);
    }

    /*
    |--------------------------------------------------------------------------
    | SHOW
    |--------------------------------------------------------------------------
    */

    public function test_usuario_autenticado_puede_consultar_actividad(): void
    {
        $this->autenticar();

        $dependencias = $this->crearDependencias();

        $actividad = Actividad::factory()->create([
            'proyecto_id' => $dependencias['proyecto']->id,
            'tipo_actividad_id' => $dependencias['tipoActividad']->id,
        ]);

        $response = $this->getJson(
            "/api/actividades/{$actividad->id}"
        );

        $response
            ->assertStatus(200)
            ->assertJsonPath(
                'actividad.id',
                $actividad->id
            )
            ->assertJsonStructure([
                'message',
                'actividad' => [
                    'id',
                    'nombre',
                    'proyecto',
                    'tipo_actividad',
                ],
            ]);
    }

    public function test_consultar_actividad_inexistente_devuelve_404(): void
    {
        $this->autenticar();

        $response = $this->getJson('/api/actividades/999999');

        $response->assertStatus(404);
    }

    /*
    |--------------------------------------------------------------------------
    | UPDATE
    |--------------------------------------------------------------------------
    */

    public function test_usuario_autenticado_puede_actualizar_actividad(): void
    {
        $this->autenticar();

        $dependencias = $this->crearDependencias();

        $actividad = Actividad::factory()->create([
            'proyecto_id' => $dependencias['proyecto']->id,
            'tipo_actividad_id' => $dependencias['tipoActividad']->id,
        ]);

        $datos = $this->datosActividad($dependencias);

        $datos['nombre'] = 'Actividad Actualizada';
        $datos['porcentaje'] = 75;
        $datos['estado'] = 'En progreso';

        $response = $this->putJson(
            "/api/actividades/{$actividad->id}",
            $datos
        );

        $response
            ->assertStatus(200)
            ->assertJsonPath(
                'actividad.nombre',
                'Actividad Actualizada'
            )
            ->assertJsonPath(
                'actividad.porcentaje',
                75
            );

        $this->assertDatabaseHas('actividades', [
            'id' => $actividad->id,
            'nombre' => 'Actividad Actualizada',
            'porcentaje' => 75,
            'estado' => 'En progreso',
        ]);
    }

    public function test_actualizar_actividad_valida_datos(): void
    {
        $this->autenticar();

        $dependencias = $this->crearDependencias();

        $actividad = Actividad::factory()->create([
            'proyecto_id' => $dependencias['proyecto']->id,
            'tipo_actividad_id' => $dependencias['tipoActividad']->id,
        ]);

        $datos = $this->datosActividad($dependencias);

        $datos['prioridad'] = 'Incorrecta';

        $response = $this->putJson(
            "/api/actividades/{$actividad->id}",
            $datos
        );

        $response
            ->assertStatus(422)
            ->assertJsonValidationErrors(['prioridad']);
    }

    /*
    |--------------------------------------------------------------------------
    | DELETE
    |--------------------------------------------------------------------------
    */

    public function test_usuario_autenticado_puede_eliminar_actividad(): void
    {
        $this->autenticar();

        $dependencias = $this->crearDependencias();

        $actividad = Actividad::factory()->create([
            'proyecto_id' => $dependencias['proyecto']->id,
            'tipo_actividad_id' => $dependencias['tipoActividad']->id,
        ]);

        $response = $this->deleteJson(
            "/api/actividades/{$actividad->id}"
        );

        $response
            ->assertStatus(200)
            ->assertJson([
                'message' => 'Actividad eliminada correctamente.',
            ]);

        $this->assertDatabaseMissing('actividades', [
            'id' => $actividad->id,
        ]);
    }

    public function test_no_autenticado_no_puede_crear_actividad(): void
    {
        $dependencias = $this->crearDependencias();

        $datos = $this->datosActividad($dependencias);

        $response = $this->postJson(
            '/api/actividades',
            $datos
        );

        $response->assertStatus(401);
    }
}