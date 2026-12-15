<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AccesoTest extends TestCase
{
    use RefreshDatabase;

    public function test_un_visitante_puede_ver_la_cartelera(): void
    {
        $this->get('/')->assertOk()->assertSee('Cartelera');
    }

    public function test_un_espectador_puede_registrarse_y_queda_como_espectador(): void
    {
        $respuesta = $this->post('/registro', [
            'name' => 'Bulma Briefs',
            'email' => 'bulma@torneo.test',
            'password' => 'password123',
            'password_confirmation' => 'password123',
        ]);

        $respuesta->assertRedirect(route('panel'));
        $this->assertAuthenticated();
        $this->assertDatabaseHas('users', [
            'email' => 'bulma@torneo.test',
            'rol' => User::ROL_ESPECTADOR,
        ]);
    }

    public function test_el_registro_valida_correo_y_contraseña(): void
    {
        $this->post('/registro', [
            'name' => 'X',
            'email' => 'no-es-un-correo',
            'password' => 'corta',
            'password_confirmation' => 'distinta',
        ])->assertSessionHasErrors(['name', 'email', 'password']);
    }

    public function test_un_usuario_puede_iniciar_y_cerrar_sesion(): void
    {
        $usuario = User::factory()->create([
            'rol' => User::ROL_ADMIN,
            'password' => 'password',
        ]);

        $this->post('/login', ['email' => $usuario->email, 'password' => 'password'])
            ->assertRedirect(route('panel'));
        $this->assertAuthenticatedAs($usuario);

        $this->post('/salir')->assertRedirect(route('cartelera'));
        $this->assertGuest();
    }

    public function test_un_espectador_no_puede_entrar_a_las_rutas_de_administracion(): void
    {
        $espectador = User::factory()->create(['rol' => User::ROL_ESPECTADOR]);

        $this->actingAs($espectador)->get('/peleadores/crear')->assertForbidden();
        $this->actingAs($espectador)->post('/peleadores', [])->assertForbidden();
    }

    public function test_un_visitante_es_redirigido_al_login(): void
    {
        $this->get('/peleadores/crear')->assertRedirect(route('login'));
    }
}
