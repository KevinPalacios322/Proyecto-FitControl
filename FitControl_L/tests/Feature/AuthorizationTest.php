<?php

namespace Tests\Feature;

use App\Models\Rol;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Laravel\Sanctum\Sanctum;
use Tests\TestCase;

class AuthorizationTest extends TestCase
{
    use RefreshDatabase;

    public function test_el_cliente_no_puede_acceder_a_la_administracion(): void
    {
        $cliente = User::factory()->create(['rol_id' => $this->rol(Rol::CLIENTE)->id]);

        $this->actingAs($cliente)->get('/clientes')->assertForbidden();
        $this->actingAs($cliente)->get('/mi-perfil')->assertOk();
    }

    public function test_el_entrenador_puede_ver_ejercicios_pero_no_clientes(): void
    {
        $entrenador = User::factory()->create(['rol_id' => $this->rol(Rol::ENTRENADOR)->id]);

        $this->actingAs($entrenador)->get('/ejercicios')->assertOk();
        $this->actingAs($entrenador)->get('/clientes')->assertForbidden();
    }

    public function test_los_permisos_tambien_se_aplican_en_la_api(): void
    {
        $entrenador = User::factory()->create(['rol_id' => $this->rol(Rol::ENTRENADOR)->id]);
        Sanctum::actingAs($entrenador);

        $this->getJson('/api/ejercicios')->assertOk();
        $this->getJson('/api/clientes')->assertForbidden();
    }

    private function rol(string $codigo): Rol
    {
        return Rol::firstOrCreate(['codigo' => $codigo], ['nombre' => ucfirst($codigo)]);
    }
}
