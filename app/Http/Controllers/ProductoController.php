<?php

namespace App\Http\Controllers;

use App\Models\Producto;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

// Productos del PRODUCTOR conectado (rutas con auth + rol:productor)
class ProductoController extends Controller
{
    // Lista solo los productos del productor conectado. No recibe parámetros.
    public function index()
    {
        $productor = auth()->user()->productor;

        return view('miPortal.productos.index', [
            'productor' => $productor,
            'productos' => $productor->productos,
        ]);
    }

    // Formulario de nuevo producto. No recibe parámetros.
    public function create()
    {
        return view('miPortal.productos.create');
    }

    // Guarda el producto. Recibe por POST: nombre, descripcion, precio y stock.
    public function store(Request $request)
    {
        $productor = auth()->user()->productor;

        $request->validate([
            // El nombre no puede repetirse dentro de los productos de este productor
            'nombre' => ['required', 'max:100', Rule::unique('productos', 'nombre')->where('id_productor', $productor->id)],
            'descripcion' => 'nullable|max:255',
            'precio' => 'required|numeric|gt:0',
            'stock' => 'required|numeric|min:0',
        ], [
            'required' => 'El campo :attribute es obligatorio.',
            'max' => 'El campo :attribute no puede superar los :max caracteres.',
            'unique' => 'Ya tienes un producto con ese nombre.',
            'numeric' => 'El campo :attribute debe ser un número.',
            'gt' => 'El campo :attribute debe ser mayor que :value.',
            'min' => 'El campo :attribute no puede ser menor que :min.',
        ], [
            'nombre' => 'nombre',
            'descripcion' => 'descripción',
            'precio' => 'precio',
            'stock' => 'stock',
        ]);

        Producto::create([
            'id_productor' => $productor->id, // sale del usuario, no del formulario
            'nombre' => $request->nombre,
            'descripcion' => $request->descripcion,
            'precio' => $request->precio,
            'stock' => $request->stock,
        ]);

        return redirect()->route('productos.index')->with('exito', 'Producto creado correctamente.');
    }
}
