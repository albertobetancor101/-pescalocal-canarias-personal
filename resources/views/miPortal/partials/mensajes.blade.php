{{-- Parcial: muestra el mensaje de éxito (session 'exito') y los errores de validación. No recibe datos: los lee de la sesión. --}}
@if (session('exito'))
    <div class="exito">{{ session('exito') }}</div>
@endif

@if ($errors->any())
    <div class="errores">
        <strong>No se ha podido guardar:</strong>
        <ul>
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif
