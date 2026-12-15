@extends('layouts.app')

@section('titulo', $resultado->exists ? 'Corregir resultado' : 'Registrar resultado')

@section('contenido')
    <div style="margin-bottom: 18px;">
        <a class="enlace-accion" href="{{ route('duelos.show', $duelo) }}">← Volver al duelo</a>
    </div>

    <div class="encabezado-pagina">
        <h1>{{ $resultado->exists ? 'Corregir resultado' : 'Registrar resultado' }}</h1>
        <div class="contexto">
            <b>Duelo N.º {{ str_pad($duelo->id, 2, '0', STR_PAD_LEFT) }}</b>
            {{ ucfirst($duelo->fecha->locale('es')->isoFormat('D MMM')) }} · {{ $duelo->hora_humana }} · {{ $duelo->arena }}
        </div>
    </div>

    <section class="placa" aria-label="Contendientes del duelo" style="margin-bottom: 30px;">
        <div class="placa__cabeza">
            <span>{{ $duelo->ronda }}</span>
            <x-sello :estado="$duelo->estado" />
        </div>
        <div class="combate" style="padding: 20px 26px;">
            <div class="combate__lado">
                <div class="combate__nombre" style="font-size: 28px;">{{ $duelo->peleador1->nombre }}</div>
                <div class="combate__meta">{{ $duelo->peleador1->alias }}</div>
            </div>
            <div class="combate__versus" style="width: 46px; height: 46px; font-size: 14px;">対</div>
            <div class="combate__lado combate__lado--der">
                <div class="combate__nombre" style="font-size: 28px;">{{ $duelo->peleador2->nombre }}</div>
                <div class="combate__meta">{{ $duelo->peleador2->alias }}</div>
            </div>
        </div>
    </section>

    <form class="formulario" method="POST" action="{{ $resultado->exists ? route('resultados.update', $resultado) : route('resultados.store', $duelo) }}" data-validar>
        @csrf
        @if ($resultado->exists)
            @method('PUT')
        @endif

        <fieldset>
            <legend>Acta del combate</legend>
            <div class="grilla-campos grilla-campos--tres">
                <div class="campo">
                    <label for="ganador_id">Peleador ganador</label>
                    <select id="ganador_id" name="ganador_id" required aria-describedby="ganador_id-error">
                        <option value="">Elegí al ganador</option>
                        @foreach ([$duelo->peleador1, $duelo->peleador2] as $contendiente)
                            <option value="{{ $contendiente->id }}" @selected((int) old('ganador_id', $resultado->ganador_id) === $contendiente->id)>
                                {{ $contendiente->nombre }} — {{ $contendiente->alias }}
                            </option>
                        @endforeach
                    </select>
                    <p class="campo__error" id="ganador_id-error" data-error-campo>@error('ganador_id'){{ $message }}@enderror</p>
                </div>

                <div class="campo">
                    <label for="tipo_victoria">Tipo de victoria</label>
                    <select id="tipo_victoria" name="tipo_victoria" required aria-describedby="tipo_victoria-error">
                        <option value="">Elegí el tipo</option>
                        @foreach (App\Models\Resultado::TIPOS as $valor => $etiqueta)
                            <option value="{{ $valor }}" @selected(old('tipo_victoria', $resultado->tipo_victoria) === $valor)>{{ $etiqueta }}</option>
                        @endforeach
                    </select>
                    <p class="campo__error" id="tipo_victoria-error" data-error-campo>@error('tipo_victoria'){{ $message }}@enderror</p>
                </div>

                <div class="campo">
                    <label for="duracion_minutos">Duración en minutos</label>
                    <input id="duracion_minutos" name="duracion_minutos" type="number" value="{{ old('duracion_minutos', $resultado->duracion_minutos ?? 5) }}" required min="1" max="180" step="1" inputmode="numeric" aria-describedby="duracion_minutos-error">
                    <p class="campo__error" id="duracion_minutos-error" data-error-campo>@error('duracion_minutos'){{ $message }}@enderror</p>
                </div>

                <div class="campo campo--ancho">
                    <label for="observaciones">Observaciones <span class="opcional">(opcional)</span></label>
                    <textarea id="observaciones" name="observaciones" maxlength="600" placeholder="Cómo terminó el combate, incidentes, decisión de los jueces…" aria-describedby="observaciones-error observaciones-contador" data-contador="observaciones-contador">{{ old('observaciones', $resultado->observaciones) }}</textarea>
                    <div style="display: flex; justify-content: space-between; gap: 12px;">
                        <p class="campo__error" id="observaciones-error" data-error-campo>@error('observaciones'){{ $message }}@enderror</p>
                        <span class="campo__ayuda" id="observaciones-contador" aria-live="polite"></span>
                    </div>
                </div>
            </div>
        </fieldset>

        <div class="pie-formulario">
            <span class="nota">Al guardar, el duelo queda finalizado y el resultado se publica en la cartelera.</span>
            <a class="boton boton--linea" href="{{ route('duelos.show', $duelo) }}">Cancelar</a>
            <button class="boton" type="submit">{{ $resultado->exists ? 'Guardar corrección' : 'Registrar resultado' }}</button>
        </div>
    </form>
@endsection
