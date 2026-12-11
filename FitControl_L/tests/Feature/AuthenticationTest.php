<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AuthenticationTest extends TestCase
{
    use RefreshDatabase;

    public function test_un_usuario_puede_iniciar_sesion_en_la_web(): void
    {
        $user = User::factory()->create([
            'username' => 'recepcion',
            'password' => '12345678',
        ]);

        $response = $this->post('/login', [
            'username' => 'recepcion',
            'password' => '12345678',
        ]);

        $response->assertRedirect('/');
        $this->assertAuthenticatedAs($user);
    }

    public function test_un_usuario_puede_iniciar_sesion_y_consultar_su_perfil_por_api(): void
    {
        $user = User::factory()->create([
            'name' => 'Recepción',
            'username' => 'recepcion',
            'password' => '12345678',
        ]);

        $response = $this->postJson('/api/login', [
            'username' => 'recepcion',
            'password' => '12345678',
        ]);

        $response->assertOk()
            ->assertJsonPath('token_type', 'Bearer')
            ->assertJsonPath('user.id', $user->id);

        $token = $response->json('token');

        $this->withToken($token)
            ->getJson('/api/me')
            ->assertOk()
            ->assertJsonPath('user.username', 'recepcion');
    }

    public function test_la_api_rechaza_credenciales_incorrectas(): void
    {
        User::factory()->create([
            'username' => 'recepcion',
            'password' => '12345678',
        ]);

        $this->postJson('/api/login', [
            'username' => 'recepcion',
            'password' => 'incorrecta',
        ])->assertUnauthorized()
            ->assertJsonPath('message', 'Credenciales incorrectas.');
    }
}
