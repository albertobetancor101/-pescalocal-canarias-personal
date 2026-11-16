<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

// Deja pasar solo a los usuarios con el rol indicado en la ruta: ->middleware('rol:productor')
class RolMiddleware
{
    public function handle(Request $request, Closure $next, string $rol): Response
    {
        // Si no hay usuario o su rol es otro: 403 (prohibido)
        if (! $request->user() || $request->user()->rol !== $rol) {
            abort(403);
        }

        return $next($request);
    }
}
