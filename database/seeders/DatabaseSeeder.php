<?php

namespace Database\Seeders;

use App\Models\Duelo;
use App\Models\Peleador;
use App\Models\Resultado;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->usuarios();
        $this->peleadores();
        $this->duelos();
    }

    private function usuarios(): void
    {
        User::create([
            'name' => 'Muten Roshi',
            'email' => 'admin@torneo.test',
            'rol' => User::ROL_ADMIN,
            'password' => Hash::make('password'),
        ]);

        User::create([
            'name' => 'Bulma',
            'email' => 'espectador@torneo.test',
            'rol' => User::ROL_ESPECTADOR,
            'password' => Hash::make('password'),
        ]);
    }

    private function peleadores(): void
    {
        $datos = [
            ['Son Goku', 'Kakarotto', 'Universo 7 · Tierra', 'Saiyajin', 42, 'Peso medio', 'maestro', 'activo'],
            ['Vegeta', 'Príncipe Saiyajin', 'Universo 7 · Planeta Vegeta', 'Saiyajin', 44, 'Peso medio', 'avanzado', 'activo'],
            ['Piccolo', 'El Demonio', 'Universo 7 · Namek', 'Namekiano', 32, 'Peso pesado', 'avanzado', 'activo'],
            ['Son Gohan', 'Gran Saiyaman', 'Universo 7 · Tierra', 'Mestizo', 24, 'Peso medio', 'intermedio', 'activo'],
            ['Krilin', 'Monje Guerrero', 'Universo 7 · Tierra', 'Humano', 45, 'Peso ligero', 'intermedio', 'activo'],
            ['Trunks', 'Guerrero del Futuro', 'Universo 7 · Tierra', 'Mestizo', 22, 'Peso ligero', 'intermedio', 'activo'],
            ['Androide 18', 'La Gemela', 'Universo 7 · Tierra', 'Cyborg', 30, 'Peso ligero', 'avanzado', 'activo'],
            ['Yamcha', 'Lobo del Desierto', 'Universo 7 · Tierra', 'Humano', 43, 'Peso ligero', 'basico', 'activo'],
            ['Ten Shin Han', 'El Tríclope', 'Universo 7 · Tierra', 'Humano', 41, 'Peso pesado', 'intermedio', 'activo'],
            ['Chaoz', 'Guerrero Psíquico', 'Universo 7 · Tierra', 'Humano', 38, 'Peso ligero', 'basico', 'inactivo'],
            ['Freezer', 'Emperador del Mal', 'Universo 7 · Planeta Freezer', 'Mutante', 60, 'Sin restricción', 'maestro', 'activo'],
            ['Majin Buu', 'El Bombón', 'Universo 7 · Tierra', 'Majin', 5, 'Peso pesado', 'avanzado', 'inactivo'],
        ];

        foreach ($datos as [$nombre, $alias, $universo, $raza, $edad, $categoria, $nivel, $estado]) {
            Peleador::create([
                'nombre' => $nombre,
                'alias' => $alias,
                'universo' => $universo,
                'raza' => $raza,
                'edad' => $edad,
                'categoria' => $categoria,
                'nivel' => $nivel,
                'estado' => $estado,
            ]);
        }
    }

    /**
     * Cuadro de eliminación directa: cuatro cuartos resueltos, la primera
     * semifinal en curso y la segunda programada. Los combates de exhibición
     * quedan fuera del cuadro.
     */
    private function duelos(): void
    {
        $p = Peleador::pluck('id', 'nombre');
        $hoy = Carbon::today();

        $duelos = [
            [
                'peleador_1_id' => $p['Androide 18'], 'peleador_2_id' => $p['Yamcha'],
                'fecha' => $hoy->copy()->subDays(3), 'hora' => '18:00', 'arena' => 'Pabellón central',
                'ronda' => 'Cuartos de final', 'estado' => 'finalizado',
                'resultado' => ['ganador_id' => $p['Androide 18'], 'tipo_victoria' => 'rendicion', 'duracion_minutos' => 2, 'observaciones' => 'Rendición voluntaria de Yamcha.'],
            ],
            [
                'peleador_1_id' => $p['Piccolo'], 'peleador_2_id' => $p['Krilin'],
                'fecha' => $hoy->copy()->subDays(3), 'hora' => '19:10', 'arena' => 'Pabellón central',
                'ronda' => 'Cuartos de final', 'estado' => 'finalizado',
                'resultado' => ['ganador_id' => $p['Piccolo'], 'tipo_victoria' => 'nocaut', 'duracion_minutos' => 4, 'observaciones' => 'Krilin no pudo continuar tras el primer intercambio.'],
            ],
            [
                'peleador_1_id' => $p['Son Gohan'], 'peleador_2_id' => $p['Trunks'],
                'fecha' => $hoy->copy()->subDays(2), 'hora' => '17:30', 'arena' => 'Patio de los guerreros',
                'ronda' => 'Cuartos de final', 'estado' => 'finalizado',
                'resultado' => ['ganador_id' => $p['Son Gohan'], 'tipo_victoria' => 'decision', 'duracion_minutos' => 12, 'observaciones' => 'Decisión unánime de los jueces.'],
            ],
            [
                'peleador_1_id' => $p['Son Goku'], 'peleador_2_id' => $p['Vegeta'],
                'fecha' => $hoy->copy()->subDays(2), 'hora' => '19:30', 'arena' => 'Pabellón central',
                'ronda' => 'Cuartos de final', 'estado' => 'finalizado',
                'resultado' => ['ganador_id' => $p['Son Goku'], 'tipo_victoria' => 'nocaut', 'duracion_minutos' => 3, 'observaciones' => 'Goku cierra el combate con un golpe directo.'],
            ],
            [
                'peleador_1_id' => $p['Piccolo'], 'peleador_2_id' => $p['Androide 18'],
                'fecha' => $hoy->copy(), 'hora' => '17:30', 'arena' => 'Pabellón central',
                'ronda' => 'Semifinal', 'estado' => 'en_curso',
            ],
            [
                'peleador_1_id' => $p['Freezer'], 'peleador_2_id' => $p['Ten Shin Han'],
                'fecha' => $hoy->copy(), 'hora' => '20:00', 'arena' => 'Arena flotante',
                'ronda' => 'Combate de exhibición', 'estado' => 'programado',
            ],
            [
                'peleador_1_id' => $p['Son Gohan'], 'peleador_2_id' => $p['Son Goku'],
                'fecha' => $hoy->copy()->addDay(), 'hora' => '19:00', 'arena' => 'Pabellón central',
                'ronda' => 'Semifinal', 'estado' => 'programado',
            ],
            [
                'peleador_1_id' => $p['Yamcha'], 'peleador_2_id' => $p['Krilin'],
                'fecha' => $hoy->copy()->addDays(2), 'hora' => '18:00', 'arena' => 'Patio de los guerreros',
                'ronda' => 'Combate de exhibición', 'estado' => 'programado',
            ],
            [
                'peleador_1_id' => $p['Yamcha'], 'peleador_2_id' => $p['Ten Shin Han'],
                'fecha' => $hoy->copy()->addDays(3), 'hora' => '20:00', 'arena' => 'Arena flotante',
                'ronda' => 'Combate de exhibición', 'estado' => 'programado',
            ],
            [
                'peleador_1_id' => $p['Chaoz'], 'peleador_2_id' => $p['Majin Buu'],
                'fecha' => $hoy->copy()->subDays(2), 'hora' => '21:00', 'arena' => 'Patio de los guerreros',
                'ronda' => 'Combate de exhibición', 'estado' => 'cancelado',
            ],
        ];

        foreach ($duelos as $datos) {
            $resultado = $datos['resultado'] ?? null;
            unset($datos['resultado']);

            $duelo = Duelo::create($datos);

            if ($resultado) {
                Resultado::create([
                    'duelo_id' => $duelo->id,
                    ...$resultado,
                ]);
            }
        }
    }
}
