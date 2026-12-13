<?php

namespace Tests\Feature;

use App\Models\Rol;
use App\Models\User;
use Illuminate\Auth\Notifications\ResetPassword;
use Illuminate\Auth\Notifications\VerifyEmail;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Notification;
use Laravel\Sanctum\Sanctum;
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

    public function test_un_usuario_puede_iniciar_sesion_en_la_web_con_su_correo(): void
    {
        $user = User::factory()->create([
            'email' => 'recepcion@fitcontrol.test',
            'password' => '12345678',
        ]);

        $response = $this->post('/login', [
            'login' => 'recepcion@fitcontrol.test',
            'password' => '12345678',
        ]);

        $response->assertRedirect('/');
        $this->assertAuthenticatedAs($user);
    }

    public function test_un_usuario_sin_correo_verificado_no_puede_iniciar_sesion(): void
    {
        $user = User::factory()->unverified()->create([
            'username' => 'sinverificar',
            'password' => '12345678',
        ]);

        $this->post('/login', ['username' => 'sinverificar', 'password' => '12345678'])
            ->assertRedirect('/verificar-correo');
        $this->assertGuest();

        $this->postJson('/api/login', ['username' => 'sinverificar', 'password' => '12345678'])
            ->assertForbidden()
            ->assertJsonPath('message', 'Debes verificar tu correo antes de iniciar sesion.');
    }

    public function test_se_puede_reenviar_enlace_de_verificacion(): void
    {
        Notification::fake();
        $user = User::factory()->unverified()->create(['email' => 'pendiente@fitcontrol.test']);

        $this->post('/verificar-correo/reenvio', ['email' => $user->email])
            ->assertSessionHas('success');

        Notification::assertSentTo($user, VerifyEmail::class);
    }

    public function test_un_usuario_puede_restablecer_su_contrasena(): void
    {
        Notification::fake();
        $user = User::factory()->create(['email' => 'ana@fitcontrol.test']);

        $this->post('/recuperar-contrasena', ['email' => $user->email])
            ->assertSessionHas('success');

        $token = null;
        Notification::assertSentTo($user, ResetPassword::class, function (ResetPassword $notification) use (&$token): bool {
            $token = $notification->token;

            return true;
        });

        $this->post('/restablecer-contrasena', [
            'token' => $token,
            'email' => $user->email,
            'password' => 'nueva-clave-123',
            'password_confirmation' => 'nueva-clave-123',
        ])->assertRedirect('/login');

        $this->assertTrue(Hash::check('nueva-clave-123', $user->fresh()->password));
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

    public function test_la_api_crea_un_cliente_con_numero_de_socio_automatico(): void
    {
        $user = User::factory()->create();
        Sanctum::actingAs($user);
        Rol::firstOrCreate(['codigo' => Rol::CLIENTE], ['nombre' => 'Cliente']);
        $this->postJson('/api/clientes', [
            'nombre' => 'Ana',
            'apellido' => 'López',
            'documento_identidad' => '0801199900001',
            'telefono' => '9999-9999',
            'correo' => 'ana.lopez@fitcontrol.test',
            'fecha_nacimiento' => '1999-01-01',
            'username' => 'ana.lopez',
            'password' => '12345678',
            'password_confirmation' => '12345678',
        ])->assertCreated()
            ->assertJsonPath('numero_socio', 'SOC-000001')
            ->assertJsonPath('correo', 'ana.lopez@fitcontrol.test');

        $this->assertDatabaseHas('users', [
            'email' => 'ana.lopez@fitcontrol.test',
            'username' => 'ana.lopez99',
        ]);
    }
}
