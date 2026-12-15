<?php

namespace App\Http\Controllers;

use App\Models\Duelo;
use App\Models\Peleador;
use App\Models\Resultado;
use Illuminate\Support\Facades\DB;

class PanelController extends Controller
{
    public function index()
    {
        $proximo = Duelo::with(['peleador1', 'peleador2', 'resultado'])
            ->whereIn('estado', ['programado', 'en_curso'])
            ->orderBy('fecha')->orderBy('hora')
            ->first();

        $jornada = Duelo::with(['peleador1', 'peleador2'])
            ->whereDate('fecha', now()->toDateString())
            ->orderBy('hora')
            ->get();

        $finalizadosHoy = $jornada->where('estado', 'finalizado')->count();
        $cancelados = Duelo::where('estado', 'cancelado')->count();
        $recientes = Duelo::with(['peleador1', 'peleador2', 'resultado.ganador'])
            ->finalizados()
            ->orderByDesc('fecha')->orderByDesc('hora')
            ->take(4)->get();

        $plantel = Peleador::orderByDesc('created_at')->take(5)->get();

        $resumen = [
            'activos' => Peleador::where('estado', 'activo')->count(),
            'inactivos' => Peleador::where('estado', 'inactivo')->count(),
            'programados' => Duelo::where('estado', 'programado')->count(),
            'enCurso' => Duelo::where('estado', 'en_curso')->count(),
            'resueltos' => Resultado::count(),
            'jornada' => $jornada->count(),
            'finalizadosHoy' => $finalizadosHoy,
            'cancelados' => $cancelados,
        ];

        return view('panel.index', compact('proximo', 'jornada', 'recientes', 'plantel', 'resumen'));
    }
}
