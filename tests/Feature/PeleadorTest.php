<?php

namespace Tests\Feature;

use App\Models\Peleador;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PeleadorTest extends TestCase
{
    use RefreshDatabase;

    private function admin(): User
    {
        return User::factory()->create(['rol' => User::ROL_ADMIN]);
    }

    public function test_el_plantel_es_público(): void
    {
        Peleador::create([
            'nombre' => 'Son Goku', 'alias' => 'Kakarotto', 'universo' => 'Universo 7 · Tierra',
            'raza' => 'Saiyajin', 'edad' => 42, 'categoria' => 'Peso medio',
            'nivel' => 'maestro', 'estado' => 'activo',
        ]);

        $this->get('/peleadores')->assertOk()->assertSee('Son Goku');
    }

    public function test_un_admin_puede_inscribir_un_peleador(): void
    {
        $this->actingAs($this->admin())->post('/peleadores', [
            'nombre' => 'Vegeta',
            'alias' => 'Príncipe Saiyajin',
            'universo' => 'Universo 7 · Planeta Vegeta',
            'raza' => 'Saiyajin',
            'edad' => 44,
            'categoria' => 'Peso medio',
            'nivel' => 'avanzado',
            'estado' => 'activo',
        ])->assertRedirect();

        $this->assertDatabaseHas('peleadores', ['nombre' => 'Vegeta', 'estado' => 'activo']);
    }

    public function test_el_formulario_valida_los_campos_obligatorios(): void
    {
        $this->actingAs($this->admin())->post('/peleadores', [
            'nombre' => 'A',
            'edad' => 0,
            'categoria' => 'Peso inexistente',
            'nivel' => 'divino',
        ])->assertSessionHasErrors(['nombre', 'alias', 'universo', 'raza', 'edad', 'categoria', 'nivel', 'estado']);
    }

    public function test_un_peleador_con_duelos_se_da_de_baja_en_lugar_de_eliminarse(): void
    {
        $admin = $this->admin();
        $p1 = Peleador::create(['nombre' => 'Goku', 'alias' => 'Kakarotto', 'universo' => 'Tierra', 'raza' => 'Saiyajin', 'edad' => 42, 'categoria' => 'Peso medio', 'nivel' => 'maestro', 'estado' => 'activo']);
        $p2 = Peleador::create(['nombre' => 'Vegeta', 'alias' => 'Príncipe', 'universo' => 'Vegeta', 'raza' => 'Saiyajin', 'edad' => 44, 'categoria' => 'Peso medio', 'nivel' => 'avanzado', 'estado' => 'activo']);

        $this->actingAs($admin)->post('/duelos', [
            'peleador_1_id' => $p1->id, 'peleador_2_id' => $p2->id,
            'fecha' => now()->addDay()->toDateString(), 'hora' => '19:00',
            'arena' => 'Pabellón central', 'ronda' => 'Cuartos de final', 'estado' => 'programado',
        ]);

        $this->actingAs($admin)->delete("/peleadores/{$p1->id}")->assertRedirect(route('peleadores.index'));

        $this->assertDatabaseHas('peleadores', ['id' => $p1->id, 'estado' => 'inactivo']);
    }
}
