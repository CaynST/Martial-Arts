<?php

namespace App\Http\Controllers;

use App\Http\Requests\ResultadoRequest;
use App\Models\Duelo;
use App\Models\Resultado;

class ResultadoController extends Controller
{
    public function index()
    {
        $resultados = Resultado::with(['duelo.peleador1', 'duelo.peleador2', 'ganador'])
            ->join('duelos', 'duelos.id', '=', 'resultados.duelo_id')
            ->orderByDesc('duelos.fecha')
            ->orderByDesc('duelos.hora')
            ->select('resultados.*')
            ->paginate(10);

        return view('resultados.index', compact('resultados'));
    }

    public function create(Duelo $duelo)
    {
        $duelo->load(['peleador1', 'peleador2', 'resultado']);

        if ($duelo->estado === 'cancelado') {
            return redirect()->route('duelos.show', $duelo)
                ->with('error', 'Un duelo cancelado no admite resultados.');
        }

        if ($duelo->resultado) {
            return redirect()->route('resultados.edit', $duelo->resultado)
                ->with('error', 'Este duelo ya tiene un resultado: podés editarlo.');
        }

        return view('resultados.form', [
            'duelo' => $duelo,
            'resultado' => new Resultado(['duracion_minutos' => 5]),
        ]);
    }

    public function store(ResultadoRequest $request, Duelo $duelo)
    {
        $duelo->resultado()->create($request->validated());
        $duelo->update(['estado' => 'finalizado']);

        return redirect()->route('duelos.show', $duelo)
            ->with('exito', 'Resultado registrado. El duelo quedó cerrado.');
    }

    public function edit(Resultado $resultado)
    {
        $resultado->load(['duelo.peleador1', 'duelo.peleador2']);

        return view('resultados.form', [
            'duelo' => $resultado->duelo,
            'resultado' => $resultado,
        ]);
    }

    public function update(ResultadoRequest $request, Resultado $resultado)
    {
        $resultado->update($request->validated());

        return redirect()->route('duelos.show', $resultado->duelo)
            ->with('exito', 'El resultado fue corregido.');
    }

    public function destroy(Resultado $resultado)
    {
        $duelo = $resultado->duelo;
        $resultado->delete();
        $duelo->update(['estado' => 'programado']);

        return redirect()->route('duelos.show', $duelo)
            ->with('exito', 'El resultado fue eliminado y el duelo volvió a estar programado.');
    }
}
