<?php

namespace Tests\Feature;

use App\Models\Duelo;
use App\Models\Peleador;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class DueloTest extends TestCase
{
    use RefreshDatabase;

    private function admin(): User
    {
        return User::factory()->create(['rol' => User::ROL_ADMIN]);
    }

    private function peleador(string $nombre): Peleador
    {
        return Peleador::create([
            'nombre' => $nombre, 'alias' => $nombre, 'universo' => 'Universo 7',
            'raza' => 'Saiyajin', 'edad' => 30, 'categoria' => 'Peso medio',
            'nivel' => 'avanzado', 'estado' => 'activo',
        ]);
    }

    public function test_un_duelo_necesita_dos_peleadores_distintos(): void
    {
        $p = $this->peleador('Goku');

        $this->actingAs($this->admin())->post('/duelos', [
            'peleador_1_id' => $p->id, 'peleador_2_id' => $p->id,
            'fecha' => now()->addDay()->toDateString(), 'hora' => '19:00',
            'arena' => 'Pabellón central', 'ronda' => 'Cuartos de final', 'estado' => 'programado',
        ])->assertSessionHasErrors(['peleador_2_id']);
    }

    public function test_un_admin_puede_programar_un_duelo(): void
    {
        $p1 = $this->peleador('Goku');
        $p2 = $this->peleador('Vegeta');

        $this->actingAs($this->admin())->post('/duelos', [
            'peleador_1_id' => $p1->id, 'peleador_2_id' => $p2->id,
            'fecha' => now()->addDay()->toDateString(), 'hora' => '19:00',
            'arena' => 'Pabellón central', 'ronda' => 'Cuartos de final', 'estado' => 'programado',
        ])->assertRedirect();

        $this->assertDatabaseCount('duelos', 1);
    }

    public function test_un_duelo_cancelado_se_marca_y_no_admite_resultado(): void
    {
        $admin = $this->admin();
        $p1 = $this->peleador('Goku');
        $p2 = $this->peleador('Vegeta');
        $duelo = Duelo::create([
            'peleador_1_id' => $p1->id, 'peleador_2_id' => $p2->id,
            'fecha' => now()->toDateString(), 'hora' => '19:00',
            'arena' => 'Pabellón central', 'ronda' => 'Cuartos de final', 'estado' => 'programado',
        ]);

        $this->actingAs($admin)->patch("/duelos/{$duelo->id}/cancelar")->assertRedirect();
        $this->assertDatabaseHas('duelos', ['id' => $duelo->id, 'estado' => 'cancelado']);

        $this->get("/duelos/{$duelo->id}/resultado/crear")->assertRedirect(route('duelos.show', $duelo));
    }
}
