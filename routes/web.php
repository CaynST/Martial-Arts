<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\CarteleraController;
use App\Http\Controllers\DueloController;
use App\Http\Controllers\PanelController;
use App\Http\Controllers\PeleadorController;
use App\Http\Controllers\ResultadoController;
use Illuminate\Support\Facades\Route;

Route::get('/', [CarteleraController::class, 'index'])->name('cartelera');

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'loginForm'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->middleware('throttle:6,1');
    Route::get('/registro', [AuthController::class, 'registroForm'])->name('registro');
    Route::post('/registro', [AuthController::class, 'registro'])->middleware('throttle:6,1');
});

Route::post('/salir', [AuthController::class, 'logout'])->middleware('auth')->name('salir');

Route::get('/panel', [PanelController::class, 'index'])->middleware('auth')->name('panel');

Route::get('/peleadores', [PeleadorController::class, 'index'])->name('peleadores.index');
Route::get('/peleadores/{peleador}', [PeleadorController::class, 'show'])->whereNumber('peleador')->name('peleadores.show');

Route::get('/duelos', [DueloController::class, 'index'])->name('duelos.index');
Route::get('/duelos/{duelo}', [DueloController::class, 'show'])->whereNumber('duelo')->name('duelos.show');

Route::get('/resultados', [ResultadoController::class, 'index'])->name('resultados.index');

Route::middleware(['auth', 'admin'])->group(function () {
    Route::get('/peleadores/crear', [PeleadorController::class, 'create'])->name('peleadores.create');
    Route::post('/peleadores', [PeleadorController::class, 'store'])->name('peleadores.store');
    Route::get('/peleadores/{peleador}/editar', [PeleadorController::class, 'edit'])->name('peleadores.edit');
    Route::put('/peleadores/{peleador}', [PeleadorController::class, 'update'])->name('peleadores.update');
    Route::delete('/peleadores/{peleador}', [PeleadorController::class, 'destroy'])->name('peleadores.destroy');
    Route::patch('/peleadores/{peleador}/estado', [PeleadorController::class, 'estado'])->name('peleadores.estado');

    Route::get('/duelos/crear', [DueloController::class, 'create'])->name('duelos.create');
    Route::post('/duelos', [DueloController::class, 'store'])->name('duelos.store');
    Route::get('/duelos/{duelo}/editar', [DueloController::class, 'edit'])->name('duelos.edit');
    Route::put('/duelos/{duelo}', [DueloController::class, 'update'])->name('duelos.update');
    Route::delete('/duelos/{duelo}', [DueloController::class, 'destroy'])->name('duelos.destroy');
    Route::patch('/duelos/{duelo}/iniciar', [DueloController::class, 'iniciar'])->name('duelos.iniciar');
    Route::patch('/duelos/{duelo}/cancelar', [DueloController::class, 'cancelar'])->name('duelos.cancelar');

    Route::get('/duelos/{duelo}/resultado/crear', [ResultadoController::class, 'create'])->name('resultados.create');
    Route::post('/duelos/{duelo}/resultado', [ResultadoController::class, 'store'])->name('resultados.store');
    Route::get('/resultados/{resultado}/editar', [ResultadoController::class, 'edit'])->name('resultados.edit');
    Route::put('/resultados/{resultado}', [ResultadoController::class, 'update'])->name('resultados.update');
    Route::delete('/resultados/{resultado}', [ResultadoController::class, 'destroy'])->name('resultados.destroy');
});
