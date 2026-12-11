<?php

namespace App\Http\Controllers;

use App\Models\Mensaje;
use Illuminate\Http\Request;

// Práctica 6 (Alberto): muro de mensajes.
// Hay dos muros: uno para los vendedores (pescaderías) y otro para el resto de usuarios registrados.
class MuroController extends Controller
{
    // Muestra el muro que le corresponde al usuario conectado, con los mensajes más nuevos primero
    public function index()
    {
        $muro = $this->muroDelUsuario();
        $mensajes = Mensaje::where('muro', $muro)->with('user')->orderBy('fecha', 'desc')->get();

        return view('miPortal.muro.index', ['muro' => $muro, 'mensajes' => $mensajes]);
    }

    // Formulario para crear un mensaje
    public function create()
    {
        return view('miPortal.muro.create', ['muro' => $this->muroDelUsuario()]);
    }

    // Guarda el mensaje en el muro del usuario
    public function store(Request $request)
    {
        $request->validate([
            'titulo' => 'required|max:64',
            'cuerpo' => 'required|max:255',
        ], [
            'required' => 'El campo :attribute es obligatorio.',
            'max' => 'El campo :attribute no puede tener más de :max caracteres.',
        ], [
            'titulo' => 'título',
            'cuerpo' => 'mensaje',
        ]);

        Mensaje::create([
            'titulo' => $request->titulo,
            'cuerpo' => $request->cuerpo,
            'user_id' => auth()->id(),
            'muro' => $this->muroDelUsuario(),
            'fecha' => now(),
        ]);

        return redirect()->route('muro.index')->with('exito', 'Mensaje publicado en el muro.');
    }

    // Los usuarios con rol pescadería van al muro de vendedores; los demás, al de usuarios
    private function muroDelUsuario()
    {
        if (auth()->user()->rol == 'pescaderia') {
            return 'vendedores';
        }

        return 'usuarios';
    }
}