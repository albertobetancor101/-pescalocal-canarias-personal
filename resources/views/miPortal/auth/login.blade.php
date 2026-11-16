{{-- Vista: formulario de inicio de sesión. No recibe datos. Envía email y password a login.store. --}}
@extends('miPortal.layout')

@section('contenido')
    <h1>Iniciar sesión</h1>
    <p class="sub">Accede como productor, pescadería o cliente.</p>

    <form method="POST" action="{{ route('login.store') }}">
        @csrf
        <div class="panel login">
            <div class="fila">
                <div>
                    <label for="email">Email</label>
                    <input id="email" type="text" name="email" value="{{ old('email') }}">
                </div>
                <div>
                    <label for="password">Contraseña</label>
                    <input id="password" type="password" name="password">
                </div>
            </div>
            <p><button type="submit">Entrar</button></p>
            <p class="nota">¿No tienes cuenta? <a href="{{ route('registro') }}">Regístrate</a></p>
        </div>
    </form>
@endsection
