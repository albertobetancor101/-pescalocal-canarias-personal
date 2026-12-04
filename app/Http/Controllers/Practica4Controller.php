<?php

namespace App\Http\Controllers;

use App\Models\Sensor;

class Practica4Controller extends Controller
{
    /**
     * Práctica 4, bloque 1 (Reinaldo): muestra el formulario básico de JavaScript.
     */
    public function basicoRH()
    {
        return view('miPortal.practica4.basico_rh');
    }

    /**
     * Práctica 4, bloque 2 (Reinaldo): formulario de sensores. Pasa todos los sensores a la vista.
     */
    public function sensoresRH()
    {
        return view('miPortal.practica4.sensores_rh', ['sensores' => Sensor::all()]);
    }

    /**
     * Práctica 4, bloque 4 (Reinaldo): gráfico de lecturas. Pasa todos los sensores a la vista.
     */
    public function graficosRH()
    {
        return view('miPortal.practica4.graficos_rh', ['sensores' => Sensor::all()]);
    }
}
