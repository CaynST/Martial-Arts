<?php

namespace App\Http\Controllers;

use App\Models\Duelo;
use App\Models\Peleador;
use App\Models\Resultado;

class CarteleraController extends Controller
{
    public function index()
    {
        $proximo = Duelo::with(['peleador1', 'peleador2'])
            ->whereIn('estado', ['programado', 'en_curso'])
            ->orderBy('fecha')->orderBy('hora')
            ->first();

        $programados = Duelo::with(['peleador1', 'peleador2'])
            ->programados()
            ->orderBy('fecha')->orderBy('hora')
            ->take(6)->get();

        $finalizados = Duelo::with(['peleador1', 'peleador2', 'resultado.ganador'])
            ->finalizados()
            ->orderByDesc('fecha')->orderByDesc('hora')
            ->take(5)->get();

        $plantel = Peleador::activos()->orderBy('nombre')->take(5)->get();

        $resumen = [
            'peleadores' => Peleador::activos()->count(),
            'duelos' => Duelo::count(),
            'resultados' => Resultado::count(),
        ];

        return view('cartelera', compact('proximo', 'programados', 'finalizados', 'plantel', 'resumen'));
    }
}
