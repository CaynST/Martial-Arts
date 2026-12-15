@extends('layouts.app')

@section('titulo', $peleador->exists ? 'Editar peleador' : 'Inscribir peleador')

@section('contenido')
    <div class="encabezado-pagina">
        <h1>{{ $peleador->exists ? 'Editar ficha' : 'Inscribir peleador' }}</h1>
        <div class="contexto">
            <b>{{ $peleador->exists ? $peleador->nombre : 'Nueva inscripción' }}</b>
            <a href="{{ $peleador->exists ? route('peleadores.show', $peleador) : route('peleadores.index') }}">Volver al plantel</a>
        </div>
    </div>

    <form class="formulario" method="POST" action="{{ $peleador->exists ? route('peleadores.update', $peleador) : route('peleadores.store') }}" data-validar>
        @csrf
        @if ($peleador->exists)
            @method('PUT')
        @endif

        <fieldset>
            <legend>Identidad</legend>
            <div class="grilla-campos">
                <div class="campo">
                    <label for="nombre">Nombre del peleador</label>
                    <input id="nombre" name="nombre" type="text" value="{{ old('nombre', $peleador->nombre) }}" required minlength="3" maxlength="80" autocomplete="off" aria-describedby="nombre-error">
                    <p class="campo__error" id="nombre-error" data-error-campo>@error('nombre'){{ $message }}@enderror</p>
                </div>

                <div class="campo">
                    <label for="alias">Alias de combate</label>
                    <input id="alias" name="alias" type="text" value="{{ old('alias', $peleador->alias) }}" required minlength="3" maxlength="80" autocomplete="off" aria-describedby="alias-error">
                    <p class="campo__error" id="alias-error" data-error-campo>@error('alias'){{ $message }}@enderror</p>
                </div>

                <div class="campo">
                    <label for="universo">Universo o planeta</label>
                    <input id="universo" name="universo" type="text" value="{{ old('universo', $peleador->universo) }}" required minlength="3" maxlength="80" placeholder="Universo 7 · Tierra" aria-describedby="universo-error">
                    <p class="campo__error" id="universo-error" data-error-campo>@error('universo'){{ $message }}@enderror</p>
                </div>

                <div class="campo">
                    <label for="raza">Raza o especie</label>
                    <input id="raza" name="raza" type="text" value="{{ old('raza', $peleador->raza) }}" required minlength="3" maxlength="60" placeholder="Saiyajin" aria-describedby="raza-error">
                    <p class="campo__error" id="raza-error" data-error-campo>@error('raza'){{ $message }}@enderror</p>
                </div>
            </div>
        </fieldset>

        <fieldset>
            <legend>Combate</legend>
            <div class="grilla-campos grilla-campos--tres">
                <div class="campo">
                    <label for="edad">Edad</label>
                    <input id="edad" name="edad" type="number" value="{{ old('edad', $peleador->edad) }}" required min="1" max="999" step="1" inputmode="numeric" aria-describedby="edad-error">
                    <p class="campo__error" id="edad-error" data-error-campo>@error('edad'){{ $message }}@enderror</p>
                </div>

                <div class="campo">
                    <label for="categoria">Categoría de combate</label>
                    <select id="categoria" name="categoria" required aria-describedby="categoria-error">
                        <option value="">Elegí una categoría</option>
                        @foreach (App\Models\Peleador::CATEGORIAS as $categoria)
                            <option value="{{ $categoria }}" @selected(old('categoria', $peleador->categoria) === $categoria)>{{ $categoria }}</option>
                        @endforeach
                    </select>
                    <p class="campo__error" id="categoria-error" data-error-campo>@error('categoria'){{ $message }}@enderror</p>
                </div>

                <div class="campo">
                    <label for="nivel">Nivel de experiencia</label>
                    <select id="nivel" name="nivel" required aria-describedby="nivel-error">
                        @foreach (App\Models\Peleador::NIVELES as $valor => $etiqueta)
                            <option value="{{ $valor }}" @selected(old('nivel', $peleador->nivel) === $valor)>{{ $etiqueta }}</option>
                        @endforeach
                    </select>
                    <p class="campo__error" id="nivel-error" data-error-campo>@error('nivel'){{ $message }}@enderror</p>
                </div>

                <div class="campo">
                    <label for="estado">Estado de participación</label>
                    <select id="estado" name="estado" required aria-describedby="estado-error">
                        @foreach (App\Models\Peleador::ESTADOS as $valor => $etiqueta)
                            <option value="{{ $valor }}" @selected(old('estado', $peleador->estado ?? 'activo') === $valor)>{{ $etiqueta }}</option>
                        @endforeach
                    </select>
                    <p class="campo__error" id="estado-error" data-error-campo>@error('estado'){{ $message }}@enderror</p>
                </div>
            </div>
            <p class="campo__ayuda margen-arriba">El nivel se muestra con la cinta correspondiente en el plantel y las fichas.</p>
        </fieldset>

        <div class="pie-formulario">
            <span class="nota">Todos los campos son obligatorios. Se validan en el navegador y en el servidor.</span>
            <a class="boton boton--linea" href="{{ $peleador->exists ? route('peleadores.show', $peleador) : route('peleadores.index') }}">Cancelar</a>
            <button class="boton" type="submit">{{ $peleador->exists ? 'Guardar cambios' : 'Inscribir peleador' }}</button>
        </div>
    </form>
@endsection
