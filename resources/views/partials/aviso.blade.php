@if (session('exito'))
    <div class="aviso" role="status">
        <x-icono nombre="check" />
        <span>{{ session('exito') }}</span>
    </div>
@endif

@if (session('error'))
    <div class="aviso aviso--error" role="alert">
        <x-icono nombre="alerta" />
        <span>{{ session('error') }}</span>
    </div>
@endif

@if ($errors->any())
    <div class="aviso aviso--error" role="alert">
        <x-icono nombre="alerta" />
        <div>
            <strong>Revisá los campos marcados.</strong>
            <ul style="margin: 6px 0 0; padding-left: 18px;">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    </div>
@endif
