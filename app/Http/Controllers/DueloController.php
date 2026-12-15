<?php

namespace App\Http\Controllers;

use App\Http\Requests\DueloRequest;
use App\Models\Duelo;
use App\Models\Peleador;
use Illuminate\Http\Request;

class DueloController extends Controller
{
    public function index(Request $request)
    {
        $filtros = $request->only(['q', 'estado', 'ronda', 'arena']);

        $duelos = Duelo::query()
            ->with(['peleador1', 'peleador2', 'resultado.ganador'])
            ->when($filtros['q'] ?? null, function ($query, $q) {
                $query->where(function ($sub) use ($q) {
                    $sub->whereHas('peleador1', fn ($p) => $p->where('nombre', 'like', "%{$q}%")->orWhere('alias', 'like', "%{$q}%"))
                        ->orWhereHas('peleador2', fn ($p) => $p->where('nombre', 'like', "%{$q}%")->orWhere('alias', 'like', "%{$q}%"))
                        ->orWhere('arena', 'like', "%{$q}%");
                });
            })
            ->when($filtros['estado'] ?? null, fn ($q, $estado) => $q->where('estado', $estado))
            ->when($filtros['ronda'] ?? null, fn ($q, $ronda) => $q->where('ronda', $ronda))
            ->when($filtros['arena'] ?? null, fn ($q, $arena) => $q->where('arena', $arena))
            ->orderByRaw("CASE WHEN estado IN ('programado','en_curso') THEN 0 ELSE 1 END")
            ->orderByRaw("CASE WHEN estado IN ('programado','en_curso') THEN fecha || ' ' || hora ELSE '' END ASC")
            ->orderByRaw("CASE WHEN estado NOT IN ('programado','en_curso') THEN fecha || ' ' || hora ELSE '' END DESC")
            ->paginate(10)
            ->withQueryString();

        $resumen = [
            'programados' => Duelo::where('estado', 'programado')->count(),
            'enCurso' => Duelo::where('estado', 'en_curso')->count(),
            'finalizados' => Duelo::finalizados()->count(),
            'cancelados' => Duelo::where('estado', 'cancelado')->count(),
        ];

        $arenas = Duelo::query()->distinct()->orderBy('arena')->pluck('arena');

        return view('duelos.index', compact('duelos', 'filtros', 'resumen', 'arenas'));
    }

    public function show(Duelo $duelo)
    {
        $duelo->load(['peleador1', 'peleador2', 'resultado.ganador']);

        $mismoDia = Duelo::with(['peleador1', 'peleador2'])
            ->whereDate('fecha', $duelo->fecha)
            ->whereKeyNot($duelo->id)
            ->orderBy('hora')->get();

        return view('duelos.show', compact('duelo', 'mismoDia'));
    }

    public function create(Request $request)
    {
        return view('duelos.form', [
            'duelo' => new Duelo(['fecha' => now()->toDateString(), 'ronda' => 'Cuartos de final']),
            'peleadores' => $this->peleadoresDisponibles(),
            'preseleccion' => $request->integer('peleador'),
        ]);
    }

    public function store(DueloRequest $request)
    {
        $datos = $request->validated();

        if ($datos['estado'] === 'finalizado') {
            return back()->withInput()->withErrors([
                'estado' => 'Un duelo nuevo no puede estar finalizado. Registrá su resultado para cerrarlo.',
            ]);
        }

        $duelo = Duelo::create($datos);

        return redirect()->route('duelos.show', $duelo)
            ->with('exito', 'El duelo quedó programado en la cartelera.');
    }

    public function edit(Duelo $duelo)
    {
        return view('duelos.form', [
            'duelo' => $duelo,
            'peleadores' => $this->peleadoresDisponibles($duelo),
            'preseleccion' => null,
        ]);
    }

    public function update(DueloRequest $request, Duelo $duelo)
    {
        $datos = $request->validated();

        if ($duelo->resultado && (
            (int) $datos['peleador_1_id'] !== (int) $duelo->peleador_1_id ||
            (int) $datos['peleador_2_id'] !== (int) $duelo->peleador_2_id
        )) {
            return back()->withInput()->withErrors([
                'peleador_1_id' => 'No podés cambiar los contendientes de un duelo que ya tiene resultado. Eliminá el resultado primero.',
            ]);
        }

        if ($duelo->resultado) {
            $datos['estado'] = 'finalizado';
        } elseif ($datos['estado'] === 'finalizado') {
            return back()->withInput()->withErrors([
                'estado' => 'El duelo se marca finalizado al registrar su resultado.',
            ]);
        }

        $duelo->update($datos);

        return redirect()->route('duelos.show', $duelo)
            ->with('exito', 'El duelo fue actualizado.');
    }

    public function destroy(Duelo $duelo)
    {
        if ($duelo->resultado) {
            return back()->with('error', 'Este duelo tiene un resultado registrado. Eliminá el resultado antes de borrar el duelo.');
        }

        $duelo->delete();

        return redirect()->route('duelos.index')
            ->with('exito', 'El duelo fue eliminado de la cartelera.');
    }

    public function iniciar(Duelo $duelo)
    {
        if ($duelo->estado !== 'programado') {
            return back()->with('error', 'Solo un duelo programado puede pasar a "en curso".');
        }

        $duelo->update(['estado' => 'en_curso']);

        return back()->with('exito', 'El combate está en curso. El ring quedó a cargo de los jueces.');
    }

    public function cancelar(Duelo $duelo)
    {
        if ($duelo->resultado) {
            return back()->with('error', 'No se puede cancelar un duelo que ya tiene resultado.');
        }

        $duelo->update(['estado' => 'cancelado']);

        return back()->with('exito', 'El duelo fue cancelado y ya no admite resultados.');
    }

    private function peleadoresDisponibles(?Duelo $duelo = null)
    {
        return Peleador::query()
            ->where(function ($query) use ($duelo) {
                $query->where('estado', 'activo');
                if ($duelo) {
                    $query->orWhereIn('id', [$duelo->peleador_1_id, $duelo->peleador_2_id]);
                }
            })
            ->orderBy('nombre')
            ->get();
    }
}
