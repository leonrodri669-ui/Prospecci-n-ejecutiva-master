<?php

namespace Tests\Feature\Api;

use App\Models\Empresa;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class EmpresaApiTest extends TestCase
{
    use RefreshDatabase;

    /*
    |--------------------------------------------------------------------------
    | GET /api/empresas
    |--------------------------------------------------------------------------
    */

    public function test_usuario_autenticado_puede_listar_empresas(): void
    {
        $user = User::factory()->create();

        Empresa::create([
            'nombre' => 'Empresa Test',
            'giro' => 'Tecnología',
            'direccion' => 'Av. Test 123',
            'telefono' => '5555555555',
            'correo' => 'test@empresa.test',
            'ciudad' => 'Ciudad de México',
            'estado' => 'CDMX',
            'pais' => 'México',
            'observaciones' => 'Empresa de prueba',
            'estatus' => true,
        ]);

        $response = $this
            ->actingAs($user, 'sanctum')
            ->getJson('/api/empresas');

        $response
            ->assertStatus(200)
            ->assertJsonStructure([
                'message',
                'empresas',
            ]);
    }

    public function test_listar_empresas_devuelve_datos(): void
    {
        $user = User::factory()->create();

        Empresa::create([
            'nombre' => 'Empresa ABC',
            'giro' => 'Ciberseguridad',
            'direccion' => 'Calle Principal 100',
            'telefono' => '5555555556',
            'correo' => 'abc@empresa.test',
            'ciudad' => 'Ciudad de México',
            'estado' => 'CDMX',
            'pais' => 'México',
            'observaciones' => 'Empresa ABC de prueba',
            'estatus' => true,
        ]);

        $response = $this
            ->actingAs($user, 'sanctum')
            ->getJson('/api/empresas');

        $response
            ->assertStatus(200)
            ->assertJsonPath('empresas.0.nombre', 'Empresa ABC');
    }

    public function test_no_autenticado_no_puede_listar_empresas(): void
    {
        $response = $this->getJson('/api/empresas');

        $response->assertStatus(401);
    }

    /*
    |--------------------------------------------------------------------------
    | POST /api/empresas
    |--------------------------------------------------------------------------
    */

    public function test_usuario_autenticado_puede_crear_empresa(): void
    {
        $user = User::factory()->create();

        $datos = [
            'nombre' => 'Nueva Empresa',
            'giro' => 'Consultoría',
            'direccion' => 'Av. Reforma 100',
            'telefono' => '5555555555',
            'correo' => 'contacto@empresa.test',
            'ciudad' => 'Ciudad de México',
            'estado' => 'CDMX',
            'pais' => 'México',
            'observaciones' => 'Empresa de prueba',
            'estatus' => true,
        ];

        $response = $this
            ->actingAs($user, 'sanctum')
            ->postJson('/api/empresas', $datos);

        $response
            ->assertStatus(201)
            ->assertJsonStructure([
                'message',
                'empresa',
            ]);

        $this->assertDatabaseHas('empresas', [
            'nombre' => 'Nueva Empresa',
            'correo' => 'contacto@empresa.test',
        ]);
    }

    public function test_crear_empresa_requiere_campos_obligatorios(): void
    {
        $user = User::factory()->create();

        $response = $this
            ->actingAs($user, 'sanctum')
            ->postJson('/api/empresas', []);

        $response
            ->assertStatus(422)
            ->assertJsonValidationErrors([
                'nombre',
                'giro',
                'direccion',
            ]);
    }

    public function test_no_autenticado_no_puede_crear_empresa(): void
    {
        $response = $this->postJson('/api/empresas', [
            'nombre' => 'Empresa No Autorizada',
            'giro' => 'Tecnología',
            'direccion' => 'Calle 123',
        ]);

        $response->assertStatus(401);
    }

    /*
    |--------------------------------------------------------------------------
    | GET /api/empresas/{empresa}
    |--------------------------------------------------------------------------
    */

    public function test_usuario_autenticado_puede_consultar_empresa(): void
    {
        $user = User::factory()->create();

        $empresa = Empresa::create([
            'nombre' => 'Empresa Consulta',
            'giro' => 'Auditoría',
            'direccion' => 'Calle Consulta 10',
            'telefono' => '5555555557',
            'correo' => 'consulta@empresa.test',
            'ciudad' => 'Ciudad de México',
            'estado' => 'CDMX',
            'pais' => 'México',
            'observaciones' => 'Empresa para consulta',
            'estatus' => true,
        ]);

        $response = $this
            ->actingAs($user, 'sanctum')
            ->getJson("/api/empresas/{$empresa->id}");

        $response
            ->assertStatus(200)
            ->assertJsonStructure([
                'message',
                'empresa',
            ]);
    }

    public function test_consultar_empresa_devuelve_empresa_correcta(): void
    {
        $user = User::factory()->create();

        $empresa = Empresa::create([
            'nombre' => 'Empresa Correcta',
            'giro' => 'Pentesting',
            'direccion' => 'Calle Test 50',
            'telefono' => '5555555558',
            'correo' => 'correcta@empresa.test',
            'ciudad' => 'Ciudad de México',
            'estado' => 'CDMX',
            'pais' => 'México',
            'observaciones' => 'Empresa correcta de prueba',
            'estatus' => true,
        ]);

        $response = $this
            ->actingAs($user, 'sanctum')
            ->getJson("/api/empresas/{$empresa->id}");

        $response
            ->assertStatus(200)
            ->assertJsonPath('empresa.id', $empresa->id)
            ->assertJsonPath('empresa.nombre', 'Empresa Correcta');
    }

    public function test_consultar_empresa_inexistente_devuelve_404(): void
    {
        $user = User::factory()->create();

        $response = $this
            ->actingAs($user, 'sanctum')
            ->getJson('/api/empresas/999999');

        $response->assertStatus(404);
    }

    /*
    |--------------------------------------------------------------------------
    | PUT /api/empresas/{empresa}
    |--------------------------------------------------------------------------
    */

    public function test_usuario_autenticado_puede_actualizar_empresa(): void
    {
        $user = User::factory()->create();

        $empresa = Empresa::create([
            'nombre' => 'Empresa Original',
            'giro' => 'Original',
            'direccion' => 'Direccion Original',
            'telefono' => '5555555559',
            'correo' => 'original@empresa.test',
            'ciudad' => 'Ciudad de México',
            'estado' => 'CDMX',
            'pais' => 'México',
            'observaciones' => 'Empresa original',
            'estatus' => true,
        ]);

        $response = $this
            ->actingAs($user, 'sanctum')
            ->putJson("/api/empresas/{$empresa->id}", [
                'nombre' => 'Empresa Actualizada',
                'giro' => 'Ciberseguridad',
                'direccion' => 'Nueva Dirección',
                'estatus' => true,
            ]);

        $response
            ->assertStatus(200)
            ->assertJsonStructure([
                'message',
                'empresa',
            ]);

        $this->assertDatabaseHas('empresas', [
            'id' => $empresa->id,
            'nombre' => 'Empresa Actualizada',
            'giro' => 'Ciberseguridad',
        ]);
    }

    public function test_actualizar_empresa_valida_datos_obligatorios(): void
    {
        $user = User::factory()->create();

        $empresa = Empresa::create([
            'nombre' => 'Empresa Original',
            'giro' => 'Tecnología',
            'direccion' => 'Calle 123',
            'telefono' => '5555555560',
            'correo' => 'original2@empresa.test',
            'ciudad' => 'Ciudad de México',
            'estado' => 'CDMX',
            'pais' => 'México',
            'observaciones' => 'Empresa original',
            'estatus' => true,
        ]);

        $response = $this
            ->actingAs($user, 'sanctum')
            ->putJson("/api/empresas/{$empresa->id}", []);

        $response
            ->assertStatus(422)
            ->assertJsonValidationErrors([
                'nombre',
                'giro',
                'direccion',
            ]);
    }

    public function test_no_autenticado_no_puede_actualizar_empresa(): void
    {
        $empresa = Empresa::create([
            'nombre' => 'Empresa Original',
            'giro' => 'Tecnología',
            'direccion' => 'Calle 123',
            'telefono' => '5555555561',
            'correo' => 'protegida@empresa.test',
            'ciudad' => 'Ciudad de México',
            'estado' => 'CDMX',
            'pais' => 'México',
            'observaciones' => 'Empresa protegida',
            'estatus' => true,
        ]);

        $response = $this
            ->putJson("/api/empresas/{$empresa->id}", [
                'nombre' => 'Intento',
                'giro' => 'Intento',
                'direccion' => 'Intento',
            ]);

        $response->assertStatus(401);
    }

    /*
    |--------------------------------------------------------------------------
    | DELETE /api/empresas/{empresa}
    |--------------------------------------------------------------------------
    */

    public function test_usuario_autenticado_puede_desactivar_empresa(): void
    {
        $user = User::factory()->create();

        $empresa = Empresa::create([
            'nombre' => 'Empresa Activa',
            'giro' => 'Tecnología',
            'direccion' => 'Calle 123',
            'telefono' => '5555555562',
            'correo' => 'activa@empresa.test',
            'ciudad' => 'Ciudad de México',
            'estado' => 'CDMX',
            'pais' => 'México',
            'observaciones' => 'Empresa activa',
            'estatus' => true,
        ]);

        $response = $this
            ->actingAs($user, 'sanctum')
            ->deleteJson("/api/empresas/{$empresa->id}");

        $response
            ->assertStatus(200)
            ->assertJsonStructure([
                'message',
                'empresa',
            ]);

        $this->assertDatabaseHas('empresas', [
            'id' => $empresa->id,
            'estatus' => false,
        ]);
    }

    public function test_eliminar_empresa_no_la_borra_fisicamente(): void
    {
        $user = User::factory()->create();

        $empresa = Empresa::create([
            'nombre' => 'Empresa Desactivada',
            'giro' => 'Tecnología',
            'direccion' => 'Calle 123',
            'telefono' => '5555555563',
            'correo' => 'desactivada@empresa.test',
            'ciudad' => 'Ciudad de México',
            'estado' => 'CDMX',
            'pais' => 'México',
            'observaciones' => 'Empresa desactivada',
            'estatus' => true,
        ]);

        $this
            ->actingAs($user, 'sanctum')
            ->deleteJson("/api/empresas/{$empresa->id}");

        $this->assertDatabaseHas('empresas', [
            'id' => $empresa->id,
            'nombre' => 'Empresa Desactivada',
        ]);
    }

    public function test_no_autenticado_no_puede_desactivar_empresa(): void
    {
        $empresa = Empresa::create([
            'nombre' => 'Empresa Protegida',
            'giro' => 'Tecnología',
            'direccion' => 'Calle 123',
            'telefono' => '5555555564',
            'correo' => 'protegida2@empresa.test',
            'ciudad' => 'Ciudad de México',
            'estado' => 'CDMX',
            'pais' => 'México',
            'observaciones' => 'Empresa protegida',
            'estatus' => true,
        ]);

        $response = $this
            ->deleteJson("/api/empresas/{$empresa->id}");

        $response->assertStatus(401);
    }
}