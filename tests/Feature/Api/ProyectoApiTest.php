<?php

namespace Tests\Feature\Api;

use App\Models\Empresa;
use App\Models\Proyecto;
use App\Models\TipoProyecto;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Laravel\Sanctum\Sanctum;
use Tests\TestCase;

class ProyectoApiTest extends TestCase
{
    use RefreshDatabase;

    protected function autenticar(): User
    {
        $user = User::factory()->create();

        Sanctum::actingAs($user);

        return $user;
    }

    protected function datosProyecto(array $overrides = []): array
    {
        $empresa = Empresa::factory()->create();
        $tipoProyecto = TipoProyecto::factory()->create();

        return array_merge([
            'empresa_id' => $empresa->id,
            'tipo_proyecto_id' => $tipoProyecto->id,
            'consultor_front_id' => null,
            'consultor_back_id' => null,
            'nombre' => 'Proyecto API Test',
            'descripcion' => 'Proyecto creado para pruebas automáticas.',
            'complejidad' => 'media',
            'estado' => 'planeacion',
            'fecha_inicio' => now()->toDateString(),
            'fecha_fin' => now()->addDays(30)->toDateString(),
        ], $overrides);
    }

    public function test_usuario_autenticado_puede_listar_proyectos(): void
    {
        $this->autenticar();

        Proyecto::factory()->create();

        $response = $this->getJson('/api/proyectos');

        $response
            ->assertStatus(200)
            ->assertJsonStructure([
                'message',
                'proyectos',
            ]);
    }

    public function test_no_autenticado_no_puede_listar_proyectos(): void
    {
        $response = $this->getJson('/api/proyectos');

        $response->assertStatus(401);
    }

    public function test_usuario_autenticado_puede_crear_proyecto(): void
    {
        $this->autenticar();

        $data = $this->datosProyecto();

        $response = $this->postJson('/api/proyectos', $data);

        $response
            ->assertStatus(201)
            ->assertJsonPath('proyecto.nombre', 'Proyecto API Test')
            ->assertJsonPath('proyecto.empresa_id', $data['empresa_id'])
            ->assertJsonPath('proyecto.tipo_proyecto_id', $data['tipo_proyecto_id']);

        $this->assertDatabaseHas('proyectos', [
            'nombre' => 'Proyecto API Test',
            'empresa_id' => $data['empresa_id'],
            'tipo_proyecto_id' => $data['tipo_proyecto_id'],
        ]);
    }

    public function test_crear_proyecto_valida_empresa(): void
    {
        $this->autenticar();

        $data = $this->datosProyecto([
            'empresa_id' => 999999,
        ]);

        $response = $this->postJson('/api/proyectos', $data);

        $response
            ->assertStatus(422)
            ->assertJsonValidationErrors(['empresa_id']);
    }

    public function test_crear_proyecto_valida_tipo_de_proyecto(): void
    {
        $this->autenticar();

        $data = $this->datosProyecto([
            'tipo_proyecto_id' => 999999,
        ]);

        $response = $this->postJson('/api/proyectos', $data);

        $response
            ->assertStatus(422)
            ->assertJsonValidationErrors(['tipo_proyecto_id']);
    }

    public function test_crear_proyecto_valida_complejidad(): void
    {
        $this->autenticar();

        $data = $this->datosProyecto([
            'complejidad' => 'extrema',
        ]);

        $response = $this->postJson('/api/proyectos', $data);

        $response
            ->assertStatus(422)
            ->assertJsonValidationErrors(['complejidad']);
    }

    public function test_crear_proyecto_valida_estado(): void
    {
        $this->autenticar();

        $data = $this->datosProyecto([
            'estado' => 'invalido',
        ]);

        $response = $this->postJson('/api/proyectos', $data);

        $response
            ->assertStatus(422)
            ->assertJsonValidationErrors(['estado']);
    }

    public function test_crear_proyecto_valida_fechas(): void
    {
        $this->autenticar();

        $data = $this->datosProyecto([
            'fecha_inicio' => '2026-08-20',
            'fecha_fin' => '2026-08-10',
        ]);

        $response = $this->postJson('/api/proyectos', $data);

        $response
            ->assertStatus(422)
            ->assertJsonValidationErrors(['fecha_fin']);
    }

    public function test_usuario_autenticado_puede_consultar_proyecto(): void
    {
        $this->autenticar();

        $proyecto = Proyecto::factory()->create([
            'nombre' => 'Proyecto Consulta',
        ]);

        $response = $this->getJson("/api/proyectos/{$proyecto->id}");

        $response
            ->assertStatus(200)
            ->assertJsonPath('proyecto.id', $proyecto->id)
            ->assertJsonPath('proyecto.nombre', 'Proyecto Consulta');
    }

    public function test_consultar_proyecto_inexistente_devuelve_404(): void
    {
        $this->autenticar();

        $response = $this->getJson('/api/proyectos/999999');

        $response->assertStatus(404);
    }

    public function test_usuario_autenticado_puede_actualizar_proyecto(): void
    {
        $this->autenticar();

        $proyecto = Proyecto::factory()->create();

        $empresa = Empresa::factory()->create();
        $tipoProyecto = TipoProyecto::factory()->create();

        $data = [
            'empresa_id' => $empresa->id,
            'tipo_proyecto_id' => $tipoProyecto->id,
            'consultor_front_id' => null,
            'consultor_back_id' => null,
            'nombre' => 'Proyecto Actualizado',
            'descripcion' => 'Descripción actualizada.',
            'complejidad' => 'alta',
            'estado' => 'ejecucion',
            'fecha_inicio' => now()->toDateString(),
            'fecha_fin' => now()->addDays(45)->toDateString(),
        ];

        $response = $this->putJson(
            "/api/proyectos/{$proyecto->id}",
            $data
        );

        $response
            ->assertStatus(200)
            ->assertJsonPath('proyecto.nombre', 'Proyecto Actualizado')
            ->assertJsonPath('proyecto.complejidad', 'alta')
            ->assertJsonPath('proyecto.estado', 'ejecucion');

        $this->assertDatabaseHas('proyectos', [
            'id' => $proyecto->id,
            'nombre' => 'Proyecto Actualizado',
            'estado' => 'ejecucion',
        ]);
    }

    public function test_actualizar_proyecto_valida_datos(): void
    {
        $this->autenticar();

        $proyecto = Proyecto::factory()->create();

        $response = $this->putJson(
            "/api/proyectos/{$proyecto->id}",
            [
                'empresa_id' => 999999,
                'tipo_proyecto_id' => 999999,
                'nombre' => '',
                'complejidad' => 'invalida',
                'estado' => 'invalido',
            ]
        );

        $response->assertStatus(422);

        $response->assertJsonValidationErrors([
            'empresa_id',
            'tipo_proyecto_id',
            'nombre',
            'complejidad',
            'estado',
        ]);
    }

    public function test_usuario_autenticado_puede_eliminar_proyecto(): void
    {
        $this->autenticar();

        $proyecto = Proyecto::factory()->create();

        $response = $this->deleteJson(
            "/api/proyectos/{$proyecto->id}"
        );

        $response
            ->assertStatus(200)
            ->assertJson([
                'message' => 'Proyecto eliminado correctamente.',
            ]);

        $this->assertDatabaseMissing('proyectos', [
            'id' => $proyecto->id,
        ]);
    }

    public function test_no_autenticado_no_puede_crear_proyecto(): void
    {
        $data = $this->datosProyecto();

        $response = $this->postJson('/api/proyectos', $data);

        $response->assertStatus(401);
    }
}