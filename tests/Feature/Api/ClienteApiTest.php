<?php

namespace Tests\Feature\Api;

use App\Models\Cliente;
use App\Models\Empresa;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Laravel\Sanctum\Sanctum;
use Tests\TestCase;

class ClienteApiTest extends TestCase
{
    use RefreshDatabase;

    protected function autenticar(): User
    {
        $user = User::factory()->create();

        Sanctum::actingAs($user);

        return $user;
    }

    public function test_usuario_autenticado_puede_listar_clientes(): void
    {
        $this->autenticar();

        $empresa = Empresa::factory()->create();

        Cliente::factory()->create([
            'empresa_id' => $empresa->id,
            'nombre' => 'Cliente Test',
        ]);

        $response = $this->getJson('/api/clientes');

        $response
            ->assertStatus(200)
            ->assertJsonStructure([
                'message',
                'clientes',
            ]);
    }

    public function test_no_autenticado_no_puede_listar_clientes(): void
    {
        $response = $this->getJson('/api/clientes');

        $response->assertStatus(401);
    }

    public function test_usuario_autenticado_puede_crear_cliente(): void
    {
        $this->autenticar();

        $empresa = Empresa::factory()->create();

        $data = [
            'empresa_id' => $empresa->id,
            'nombre' => 'Cliente API',
            'puesto' => 'Director',
            'telefono' => '5551234567',
            'correo' => 'cliente@test.com',
            'principal' => true,
        ];

        $response = $this->postJson('/api/clientes', $data);

        $response
            ->assertStatus(201)
            ->assertJsonPath('cliente.nombre', 'Cliente API')
            ->assertJsonPath('cliente.empresa_id', $empresa->id);

        $this->assertDatabaseHas('clientes', [
            'nombre' => 'Cliente API',
            'empresa_id' => $empresa->id,
        ]);
    }

    public function test_crear_cliente_valida_empresa(): void
    {
        $this->autenticar();

        $response = $this->postJson('/api/clientes', [
            'empresa_id' => 999999,
            'nombre' => 'Cliente inválido',
        ]);

        $response->assertStatus(422);
        $response->assertJsonValidationErrors(['empresa_id']);
    }

    public function test_crear_cliente_valida_correo(): void
    {
        $this->autenticar();

        $empresa = Empresa::factory()->create();

        $response = $this->postJson('/api/clientes', [
            'empresa_id' => $empresa->id,
            'nombre' => 'Cliente inválido',
            'correo' => 'correo-no-valido',
        ]);

        $response->assertStatus(422);
        $response->assertJsonValidationErrors(['correo']);
    }

    public function test_usuario_autenticado_puede_consultar_cliente(): void
    {
        $this->autenticar();

        $empresa = Empresa::factory()->create();

        $cliente = Cliente::factory()->create([
            'empresa_id' => $empresa->id,
            'nombre' => 'Cliente Consulta',
        ]);

        $response = $this->getJson("/api/clientes/{$cliente->id}");

        $response
            ->assertStatus(200)
            ->assertJsonPath('cliente.id', $cliente->id)
            ->assertJsonPath('cliente.nombre', 'Cliente Consulta');
    }

    public function test_consultar_cliente_inexistente_devuelve_404(): void
    {
        $this->autenticar();

        $response = $this->getJson('/api/clientes/999999');

        $response->assertStatus(404);
    }

    public function test_usuario_autenticado_puede_actualizar_cliente(): void
    {
        $this->autenticar();

        $empresa = Empresa::factory()->create();

        $cliente = Cliente::factory()->create([
            'empresa_id' => $empresa->id,
            'nombre' => 'Cliente Original',
        ]);

        $response = $this->putJson("/api/clientes/{$cliente->id}", [
            'empresa_id' => $empresa->id,
            'nombre' => 'Cliente Actualizado',
            'puesto' => 'Gerente',
            'telefono' => '5559999999',
            'correo' => 'actualizado@test.com',
            'principal' => false,
        ]);

        $response
            ->assertStatus(200)
            ->assertJsonPath('cliente.nombre', 'Cliente Actualizado');

        $this->assertDatabaseHas('clientes', [
            'id' => $cliente->id,
            'nombre' => 'Cliente Actualizado',
        ]);
    }

    public function test_actualizar_cliente_valida_datos(): void
    {
        $this->autenticar();

        $empresa = Empresa::factory()->create();

        $cliente = Cliente::factory()->create([
            'empresa_id' => $empresa->id,
        ]);

        $response = $this->putJson("/api/clientes/{$cliente->id}", [
            'empresa_id' => 999999,
            'nombre' => '',
            'correo' => 'correo-invalido',
        ]);

        $response->assertStatus(422);

        $response->assertJsonValidationErrors([
            'empresa_id',
            'nombre',
            'correo',
        ]);
    }

    public function test_usuario_autenticado_puede_eliminar_cliente(): void
    {
        $this->autenticar();

        $empresa = Empresa::factory()->create();

        $cliente = Cliente::factory()->create([
            'empresa_id' => $empresa->id,
        ]);

        $response = $this->deleteJson("/api/clientes/{$cliente->id}");

        $response
            ->assertStatus(200)
            ->assertJson([
                'message' => 'Cliente eliminado correctamente.',
            ]);

        $this->assertDatabaseMissing('clientes', [
            'id' => $cliente->id,
        ]);
    }

    public function test_no_autenticado_no_puede_crear_cliente(): void
    {
        $empresa = Empresa::factory()->create();

        $response = $this->postJson('/api/clientes', [
            'empresa_id' => $empresa->id,
            'nombre' => 'Cliente sin auth',
        ]);

        $response->assertStatus(401);
    }
}