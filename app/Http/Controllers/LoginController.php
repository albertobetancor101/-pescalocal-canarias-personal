<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;


// Inicio y cierre de sesión (sin paquetes: solo la clase Auth de Laravel)
class LoginController extends Controller
{
    // Muestra el formulario de inicio de sesión. No recibe parámetros.
    public function create()
    {
        return view('miPortal.auth.login');
    }

    // Comprueba email y contraseña. Recibe por POST: email y password.
    public function store(Request $request)
    {
        $datos = $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ], [
            'required' => 'El campo :attribute es obligatorio.',
            'email' => 'El campo :attribute no es un email válido.',
        ], [
            'email' => 'email',
            'password' => 'contraseña',
        ]);

        // Si las credenciales no son correctas, vuelve al formulario con un error
        if (! Auth::attempt($datos)) {
            return back()->withErrors(['email' => 'El email o la contraseña no son correctos.'])->onlyInput('email');
        }

        // Nueva sesión tras el login (evita la fijación de sesión)
        $request->session()->regenerate();

        // Cada rol va a su panel
        return redirect()->route($request->user()->rutaPanel());
    }

    // Cierra la sesión. Solo por POST, para que no se pueda cerrar con un simple enlace.
    public function destroy(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login');
    }
}
