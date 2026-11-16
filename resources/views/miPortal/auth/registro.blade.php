{{-- Vista: formulario de registro. No recibe datos. Envía los datos comunes y los propios de cada rol a registro.store. --}}
@extends('miPortal.layout')

@section('contenido')
    <h1>Registrarse</h1>
    <p class="sub">Crea tu cuenta eligiendo tu rol. Rellena solo los datos de tu rol.</p>

    <form method="POST" action="{{ route('registro.store') }}">
        @csrf
        <div class="panel">
            <h2>Datos de la cuenta</h2>
            <div class="fila">
                <div>
                    <label for="name">Nombre (o nombre comercial)</label>
                    <input id="name" type="text" name="name" value="{{ old('name') }}">
                </div>
                <div>
                    <label for="email">Email</label>
                    <input id="email" type="text" name="email" value="{{ old('email') }}">
                </div>
                <div>
                    <label for="password">Contraseña (mínimo 8 caracteres)</label>
                    <input id="password" type="password" name="password">
                </div>
                <div>
                    <label for="password_confirmation">Repite la contraseña</label>
                    <input id="password_confirmation" type="password" name="password_confirmation">
                </div>
                <div>
                    <label for="rol">Rol</label>
                    <select id="rol" name="rol">
                        <option value="">-- Elige --</option>
                        <option value="productor" @selected(old('rol') == 'productor')>Productor (cofradía)</option>
                        <option value="pescaderia" @selected(old('rol') == 'pescaderia')>Pescadería</option>
                        <option value="cliente" @selected(old('rol') == 'cliente')>Cliente</option>
                    </select>
                </div>
            </div>
        </div>

        <div class="panel">
            <h2>Datos de tu rol</h2>
            <p class="nota">Productor: CIF, puerto y teléfono. Pescadería: CIF, dirección, código postal y teléfono. Cliente: código postal.</p>
            <div class="fila grupo-rol">
                <div>
                    <label for="cif">CIF (productor y pescadería)</label>
                    <input id="cif" type="text" name="cif" value="{{ old('cif') }}">
                </div>
                <div>
                    <label for="puerto">Puerto (productor)</label>
                    <input id="puerto" type="text" name="puerto" value="{{ old('puerto') }}">
                </div>
                <div>
                    <label for="direccion">Dirección (pescadería)</label>
                    <input id="direccion" type="text" name="direccion" value="{{ old('direccion') }}">
                </div>
                <div>
                    <label for="codigo_postal">Código postal (pescadería y cliente)</label>
                    <input id="codigo_postal" type="text" name="codigo_postal" value="{{ old('codigo_postal') }}">
                </div>
                <div>
                    <label for="telefono">Teléfono (productor y pescadería)</label>
                    <input id="telefono" type="text" name="telefono" value="{{ old('telefono') }}">
                </div>
            </div>
            <p><button type="submit">Crear cuenta</button></p>
            <p class="nota">¿Ya tienes cuenta? <a href="{{ route('login') }}">Inicia sesión</a></p>
        </div>
    </form>
@endsection
