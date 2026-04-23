<?php

namespace App\Http\Middleware;

use Illuminate\Auth\Middleware\Authenticate as Middleware;

class Authenticate extends Middleware
{
    /**
     * Obtén la ruta a la que debe redirigir el usuario cuando no esté autenticado.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return string|null
     */
    protected function redirectTo($request)
    {
        // Si no es una solicitud JSON, no redirige a ninguna ruta.
        if (!$request->expectsJson()) {
            return null; // Esto evitará redirecciones en una API.
        }

        // Por defecto, Laravel intenta redirigir a una ruta llamada 'login'.
        // Puedes cambiarlo aquí si necesitas redirigir a otra ruta o devolver un mensaje de error.
        return route('login');
    }
}
