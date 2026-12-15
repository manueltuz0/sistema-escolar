<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class VerificarAccesoAutorizado
{
    public function handle(Request $request, Closure $next): Response
    {
        $usuario = $request->user();

        if (
            !$usuario ||
            !in_array((int) $usuario->role_id, [2, 3, 4], true) ||
            !$usuario->activo
        ) {
            abort(403, 'No tienes autorización para acceder al sistema.');
        }

        return $next($request);
    }
}
