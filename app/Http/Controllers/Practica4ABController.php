<?php

namespace App\Http\Controllers;
use App\Models\Sensor;
use Illuminate\Http\Request;

// Práctica 4 de Alberto Betancor (AB): una vista por bloque
class Practica4ABController extends Controller
{   
    
    /**
     * Bloques 2 y 3: formulario de sensores.
     * Con ?bloque=2 en la URL solo se carga el JavaScript del bloque 2.
     */
    public function sensores(Request $request)
    {
        return view('miPortal.practica4.sensores_ab', [
            'sensores' => Sensor::all(),
            'bloque' => $request->query('bloque') == '2' ? 2 : 3,
        ]);
    }
    
    /**
     * Bloque 1: formulario básico de JavaScript. No necesita datos.
     */
    public function basico()
    {
        return view('miPortal.practica4.basico_ab');
    }

    
    /**
     * Bloque 4: gráfico de las lecturas con ApexCharts.
     */
    public function graficos()
    {
        return view('miPortal.practica4.graficos_ab', ['sensores' => Sensor::all()]);
    }
}