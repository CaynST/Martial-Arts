<?php

namespace Tests\Feature;

use App\Models\Duelo;
use App\Models\Peleador;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ResultadoTest extends TestCase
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

    private function duelo(Peleador $p1, Peleador $p2, string $estado = 'programado'): Duelo
    {
        return Duelo::create([
            'peleador_1_id' => $p1->id, 'peleador_2_id' => $p2->id,
            'fecha' => now()->toDateString(), 'hora' => '19:00',
            'arena' => 'Pabellón central', 'ronda' => 'Cuartos de final', 'estado' => $estado,
        ]);
    }

    public function test_el_ganador_debe_ser_uno_de_los_contendientes(): void
    {
        $admin = $this->admin();
        $p1 = $this->peleador('Goku');
        $p2 = $this->peleador('Vegeta');
        $ajeno = $this->peleador('Piccolo');
        $duelo = $this->duelo($p1, $p2);

        $this->actingAs($admin)->post("/duelos/{$duelo->id}/resultado", [
            'ganador_id' => $ajeno->id,
            'tipo_victoria' => 'nocaut',
            'duracion_minutos' => 5,
        ])->assertSessionHasErrors(['ganador_id']);

        $this->assertDatabaseCount('resultados', 0);
    }

    public function test_no_se_registra_resultado_en_un_duelo_cancelado(): void
    {
        $admin = $this->admin();
        $p1 = $this->peleador('Goku');
        $p2 = $this->peleador('Vegeta');
        $duelo = $this->duelo($p1, $p2, 'cancelado');

        $this->actingAs($admin)->post("/duelos/{$duelo->id}/resultado", [
            'ganador_id' => $p1->id,
            'tipo_victoria' => 'nocaut',
            'duracion_minutos' => 5,
        ])->assertSessionHasErrors(['ganador_id']);

        $this->assertDatabaseCount('resultados', 0);
    }

    public function test_un_resultado_valido_cierra_el_duelo(): void
    {
        $admin = $this->admin();
        $p1 = $this->peleador('Goku');
        $p2 = $this->peleador('Vegeta');
        $duelo = $this->duelo($p1, $p2);

        $this->actingAs($admin)->post("/duelos/{$duelo->id}/resultado", [
            'ganador_id' => $p1->id,
            'tipo_victoria' => 'decision',
            'duracion_minutos' => 12,
            'observaciones' => 'Decisión unánime.',
        ])->assertRedirect(route('duelos.show', $duelo));

        $this->assertDatabaseHas('duelos', ['id' => $duelo->id, 'estado' => 'finalizado']);
        $this->assertDatabaseHas('resultados', ['duelo_id' => $duelo->id, 'ganador_id' => $p1->id]);
    }

    public function test_no_se_puede_registrar_dos_resultados_para_el_mismo_duelo(): void
    {
        $admin = $this->admin();
        $p1 = $this->peleador('Goku');
        $p2 = $this->peleador('Vegeta');
        $duelo = $this->duelo($p1, $p2, 'finalizado');
        $duelo->resultado()->create([
            'ganador_id' => $p1->id, 'tipo_victoria' => 'nocaut',
            'duracion_minutos' => 3,
        ]);

        $this->actingAs($admin)->post("/duelos/{$duelo->id}/resultado", [
            'ganador_id' => $p2->id,
            'tipo_victoria' => 'nocaut',
            'duracion_minutos' => 4,
        ])->assertSessionHasErrors(['ganador_id']);

        $this->assertDatabaseCount('resultados', 1);
    }
}
