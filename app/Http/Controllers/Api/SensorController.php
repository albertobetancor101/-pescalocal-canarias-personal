<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Sensor;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class SensorController extends Controller
{
    /**
     * Devuelve la lista de todos los sensores.
     */
    public function index(): JsonResponse
    {
        return response()->json(Sensor::all());
    }

    /**
     * Devuelve un sensor (404 si no existe, lo gestiona el route model binding).
     */
    public function show(Sensor $sensor): JsonResponse
    {
        return response()->json($sensor);
    }

    /**
     * Devuelve las lecturas de un sensor ordenadas por fecha_hora.
     */
    public function lecturas(Sensor $sensor): JsonResponse
    {
        return response()->json($sensor->lecturas()->orderBy('fecha_hora')->get());
    }

    /**
     * Guarda una lectura nueva del sensor y la devuelve con el código 201.
     * 'valor' es obligatorio; si no llega 'fecha_hora' se usa la fecha actual.
     * Si la validación falla, Laravel responde solo con JSON y código 422.
     */
    public function guardarLectura(Request $request, Sensor $sensor): JsonResponse
    {
        $datos = $request->validate([
            'valor' => 'required|numeric|between:-9999.99,9999.99',
            'fecha_hora' => 'nullable|date',
        ], [
            'valor.required' => 'El valor es obligatorio.',
            'valor.numeric' => 'El valor debe ser un número.',
            'valor.between' => 'El valor debe estar entre -9999,99 y 9999,99.',
            'fecha_hora.date' => 'La fecha y hora no tiene un formato válido.',
        ]);

        $lectura = $sensor->lecturas()->create([
            'valor' => $datos['valor'],
            'fecha_hora' => $datos['fecha_hora'] ?? now(),
        ]);

        return response()->json($lectura, 201);
    }
}
