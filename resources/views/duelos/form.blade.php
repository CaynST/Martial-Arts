@extends('layouts.app')

@section('titulo', $duelo->exists ? 'Editar duelo' : 'Programar duelo')

@section('contenido')
    <div class="encabezado-pagina">
        <h1>{{ $duelo->exists ? 'Editar duelo' : 'Programar duelo' }}</h1>
        <div class="contexto">
            <b>{{ $duelo->exists ? 'Duelo N.º '.str_pad($duelo->id, 2, '0', STR_PAD_LEFT) : 'Nuevo combate' }}</b>
            <a href="{{ $duelo->exists ? route('duelos.show', $duelo) : route('duelos.index') }}">Volver a la cartelera</a>
        </div>
    </div>

    <form class="formulario" method="POST" action="{{ $duelo->exists ? route('duelos.update', $duelo) : route('duelos.store') }}" data-validar>
        @csrf
        @if ($duelo->exists)
            @method('PUT')
        @endif

        @if ($duelo->exists && $duelo->resultado)
            <div class="aviso" style="margin-bottom: 24px;">
                <x-icono nombre="candado" />
                <span>Este duelo ya tiene resultado. Los contendientes no se pueden cambiar; para hacerlo, eliminá primero el resultado.</span>
            </div>
        @endif

        <fieldset>
            <legend>Contendientes</legend>
            <div class="grilla-campos">
                <div class="campo">
                    <label for="peleador_1_id">Primer peleador</label>
                    <select id="peleador_1_id" name="peleador_1_id" required aria-describedby="peleador_1_id-error">
                        <option value="">Elegí un peleador</option>
                        @foreach ($peleadores as $peleador)
                            <option value="{{ $peleador->id }}" @selected((int) old('peleador_1_id', $duelo->peleador_1_id ?? $preseleccion) === $peleador->id)>
                                {{ $peleador->nombre }} — {{ $peleador->alias }} ({{ $peleador->nivel_etiqueta }})
                            </option>
                        @endforeach
                    </select>
                    <p class="campo__error" id="peleador_1_id-error" data-error-campo>@error('peleador_1_id'){{ $message }}@enderror</p>
                </div>

                <div class="campo">
                    <label for="peleador_2_id">Segundo peleador</label>
                    <select id="peleador_2_id" name="peleador_2_id" required aria-describedby="peleador_2_id-error">
                        <option value="">Elegí un peleador</option>
                        @foreach ($peleadores as $peleador)
                            <option value="{{ $peleador->id }}" @selected((int) old('peleador_2_id', $duelo->peleador_2_id) === $peleador->id)>
                                {{ $peleador->nombre }} — {{ $peleador->alias }} ({{ $peleador->nivel_etiqueta }})
                            </option>
                        @endforeach
                    </select>
                    <p class="campo__error" id="peleador_2_id-error" data-error-campo>@error('peleador_2_id'){{ $message }}@enderror</p>
                </div>
            </div>
            <p class="campo__ayuda margen-arriba">Solo se ofrecen peleadores activos, salvo que ya estén en este duelo.</p>
        </fieldset>

        <fieldset>
            <legend>Programación</legend>
            <div class="grilla-campos grilla-campos--tres">
                <div class="campo">
                    <label for="fecha">Fecha</label>
                    <input id="fecha" name="fecha" type="date" value="{{ old('fecha', $duelo->fecha?->toDateString()) }}" required aria-describedby="fecha-error">
                    <p class="campo__error" id="fecha-error" data-error-campo>@error('fecha'){{ $message }}@enderror</p>
                </div>

                <div class="campo">
                    <label for="hora">Hora</label>
                    <input id="hora" name="hora" type="time" value="{{ old('hora', $duelo->hora ? substr($duelo->hora, 0, 5) : '') }}" required aria-describedby="hora-error">
                    <p class="campo__error" id="hora-error" data-error-campo>@error('hora'){{ $message }}@enderror</p>
                </div>

                <div class="campo">
                    <label for="arena">Arena</label>
                    <input id="arena" name="arena" type="text" value="{{ old('arena', $duelo->arena) }}" required minlength="3" maxlength="80" placeholder="Pabellón central" list="arenas" aria-describedby="arena-error">
                    <datalist id="arenas">
                        <option value="Pabellón central"></option>
                        <option value="Patio de los guerreros"></option>
                        <option value="Arena flotante"></option>
                    </datalist>
                    <p class="campo__error" id="arena-error" data-error-campo>@error('arena'){{ $message }}@enderror</p>
                </div>

                <div class="campo">
                    <label for="ronda">Ronda del torneo</label>
                    <select id="ronda" name="ronda" required aria-describedby="ronda-error">
                        <option value="">Elegí una ronda</option>
                        @foreach (App\Models\Duelo::RONDAS as $ronda)
                            <option value="{{ $ronda }}" @selected(old('ronda', $duelo->ronda) === $ronda)>{{ $ronda }}</option>
                        @endforeach
                    </select>
                    <p class="campo__error" id="ronda-error" data-error-campo>@error('ronda'){{ $message }}@enderror</p>
                </div>

                <div class="campo">
                    <label for="estado">Estado del duelo</label>
                    <select id="estado" name="estado" required aria-describedby="estado-error">
                        @foreach (App\Models\Duelo::ESTADOS as $valor => $etiqueta)
                            <option value="{{ $valor }}" @selected(old('estado', $duelo->estado ?? 'programado') === $valor)>{{ $etiqueta }}</option>
                        @endforeach
                    </select>
                    <p class="campo__error" id="estado-error" data-error-campo>@error('estado'){{ $message }}@enderror</p>
                </div>
            </div>
        </fieldset>

        <div class="pie-formulario">
            <span class="nota">Todos los campos son obligatorios. El estado puede cambiarse el día del combate.</span>
            <a class="boton boton--linea" href="{{ $duelo->exists ? route('duelos.show', $duelo) : route('duelos.index') }}">Cancelar</a>
            <button class="boton" type="submit">{{ $duelo->exists ? 'Guardar cambios' : 'Programar duelo' }}</button>
        </div>
    </form>
@endsection
