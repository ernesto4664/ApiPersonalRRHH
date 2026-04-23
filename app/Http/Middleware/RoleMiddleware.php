<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class RoleMiddleware
{
    public function handle(Request $request, Closure $next, $role)
    {
        if (!$request->user() || $request->user()->role->nombre !== $role) {
            return response()->json(['message' => 'No tienes acceso a esta ruta.'], 403);
        }
        return $next($request);
    }
}