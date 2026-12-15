<?php

namespace App\Http\Controllers;

use App\Http\Requests\PeleadorRequest;
use App\Models\Peleador;
use Illuminate\Http\Request;

class PeleadorController extends Controller
{
    public function index(Request $request)
    {
        $filtros = $request->only(['q', 'categoria', 'nivel', 'estado']);

        $peleadores = Peleador::query()
            ->when($filtros['q'] ?? null, function ($query, $q) {
                $query->where(function ($sub) use ($q) {
                    $sub->where('nombre', 'like', "%{$q}%")
                        ->orWhere('alias', 'like', "%{$q}%")
                        ->orWhere('universo', 'like', "%{$q}%")
                        ->orWhere('raza', 'like', "%{$q}%");
                });
            })
            ->when($filtros['categoria'] ?? null, fn ($q, $categoria) => $q->where('categoria', $categoria))
            ->when($filtros['nivel'] ?? null, fn ($q, $nivel) => $q->where('nivel', $nivel))
            ->when($filtros['estado'] ?? null, fn ($q, $estado) => $q->where('estado', $estado))
            ->orderBy('nombre')
            ->paginate(9)
            ->withQueryString();

        $resumen = [
            'total' => Peleador::count(),
            'activos' => Peleador::where('estado', 'activo')->count(),
            'inactivos' => Peleador::where('estado', 'inactivo')->count(),
        ];

        return view('peleadores.index', compact('peleadores', 'filtros', 'resumen'));
    }

    public function show(Peleador $peleador)
    {
        $peleador->load(['victorias.duelo.peleador1', 'victorias.duelo.peleador2']);

        $duelos = $peleador->duelosQuery()->with(['peleador1', 'peleador2', 'resultado.ganador'])
            ->orderByDesc('fecha')->orderByDesc('hora')
            ->take(8)->get();

        $victorias = $peleador->victorias->count();
        $combates = $peleador->duelosQuery()->count();

        return view('peleadores.show', compact('peleador', 'duelos', 'victorias', 'combates'));
    }

    public function create()
    {
        return view('peleadores.form', ['peleador' => new Peleador()]);
    }

    public function store(PeleadorRequest $request)
    {
        $peleador = Peleador::create($request->validated());

        return redirect()->route('peleadores.show', $peleador)
            ->with('exito', "{$peleador->nombre} quedó inscripto en el torneo.");
    }

    public function edit(Peleador $peleador)
    {
        return view('peleadores.form', compact('peleador'));
    }

    public function update(PeleadorRequest $request, Peleador $peleador)
    {
        $peleador->update($request->validated());

        return redirect()->route('peleadores.show', $peleador)
            ->with('exito', 'La ficha del peleador fue actualizada.');
    }

    public function destroy(Peleador $peleador)
    {
        if ($peleador->duelosQuery()->exists()) {
            $peleador->update(['estado' => 'inactivo']);

            return redirect()->route('peleadores.index')
                ->with('exito', "{$peleador->nombre} tiene duelos registrados: quedó dado de baja en lugar de eliminarse.");
        }

        $peleador->delete();

        return redirect()->route('peleadores.index')
            ->with('exito', 'El peleador fue eliminado del torneo.');
    }

    public function estado(Peleador $peleador)
    {
        $peleador->update([
            'estado' => $peleador->estado === 'activo' ? 'inactivo' : 'activo',
        ]);

        $mensaje = $peleador->estado === 'activo'
            ? "{$peleador->nombre} vuelve a estar activo."
            : "{$peleador->nombre} pasó a inactivo.";

        return back()->with('exito', $mensaje);
    }
}
