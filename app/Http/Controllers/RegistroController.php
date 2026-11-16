<?php

namespace App\Http\Controllers;

use App\Models\Cliente;
use App\Models\Productor;
use App\Models\User;
use App\Models\Vendedor;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

// Registro de nuevos usuarios: crea la entidad de su rol y el usuario enlazado
class RegistroController extends Controller
{
    // Muestra el formulario de registro. No recibe parámetros.
    public function create()
    {
        return view('miPortal.auth.registro');
    }

    // Crea la entidad y el usuario. Recibe por POST: name, email, password (+ confirmación), rol
    // y los datos propios del rol (cif, puerto, direccion, codigo_postal, telefono).
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|max:150',
            'email' => 'required|email|max:150|unique:users,email',
            'password' => 'required|min:8|confirmed',
            'rol' => 'required|in:productor,pescaderia,cliente',
            // Los datos propios solo son obligatorios para los roles que los usan
            'cif' => 'required_if:rol,productor,pescaderia|nullable|max:12',
            'puerto' => 'required_if:rol,productor|nullable|max:100',
            'direccion' => 'required_if:rol,pescaderia|nullable|max:255',
            'codigo_postal' => 'required_if:rol,pescaderia,cliente|nullable|digits:5',
            'telefono' => 'required_if:rol,productor,pescaderia|nullable|max:20',
        ], [
            'required' => 'El campo :attribute es obligatorio.',
            'required_if' => 'El campo :attribute es obligatorio para el rol elegido.',
            'email' => 'El campo :attribute no es un email válido.',
            'unique' => 'Ya hay un usuario registrado con ese email.',
            'min' => 'El campo :attribute debe tener al menos :min caracteres.',
            'max' => 'El campo :attribute no puede superar los :max caracteres.',
            'confirmed' => 'La confirmación de la contraseña no coincide.',
            'in' => 'El rol elegido no es válido.',
            'digits' => 'El campo :attribute debe tener :digits cifras.',
        ], [
            'name' => 'nombre',
            'password' => 'contraseña',
            'rol' => 'rol',
            'cif' => 'CIF',
            'puerto' => 'puerto',
            'direccion' => 'dirección',
            'codigo_postal' => 'código postal',
            'telefono' => 'teléfono',
        ]);

        // Los campos únicos de cada tabla se comprueban aquí para no provocar un error de base de datos
        if ($request->rol == 'productor' && Productor::where('cif', $request->cif)->exists()) {
            return back()->withErrors(['cif' => 'Ya existe un productor con ese CIF.'])->withInput();
        }
        if ($request->rol == 'pescaderia' && Vendedor::where('cif', $request->cif)->exists()) {
            return back()->withErrors(['cif' => 'Ya existe una pescadería con ese CIF.'])->withInput();
        }
        if ($request->rol == 'cliente' && Cliente::where('email', $request->email)->exists()) {
            return back()->withErrors(['email' => 'Ya existe un cliente con ese email.'])->withInput();
        }

        // Transacción: o se crean la entidad y el usuario, o no se crea nada
        $usuario = DB::transaction(function () use ($request) {
            $datosUsuario = [
                'name' => $request->name,
                'email' => $request->email,
                'password' => $request->password, // el modelo User la cifra solo (cast 'hashed')
                'rol' => $request->rol,
            ];

            if ($request->rol == 'productor') {
                $productor = Productor::create([
                    'cif' => $request->cif,
                    'nombre' => $request->name,
                    'puerto' => $request->puerto,
                    'telefono' => $request->telefono,
                ]);
                $datosUsuario['id_productor'] = $productor->id;
            } elseif ($request->rol == 'pescaderia') {
                $vendedor = Vendedor::create([
                    'cif' => $request->cif,
                    'nombre_comercial' => $request->name,
                    'direccion' => $request->direccion,
                    'codigo_postal' => $request->codigo_postal,
                    'telefono' => $request->telefono,
                ]);
                $datosUsuario['id_vendedor'] = $vendedor->id;
            } else {
                $cliente = Cliente::create([
                    'nombre' => $request->name,
                    'email' => $request->email,
                    'codigo_postal' => $request->codigo_postal,
                ]);
                $datosUsuario['id_cliente'] = $cliente->id;
            }

            return User::create($datosUsuario);
        });

        // Inicia sesión con el usuario nuevo y lo lleva a su panel
        Auth::login($usuario);
        $request->session()->regenerate();

        return redirect()->route($usuario->rutaPanel())->with('exito', 'Registro completado. ¡Bienvenido!');
    }
}
