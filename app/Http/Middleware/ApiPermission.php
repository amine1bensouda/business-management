<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class ApiPermission
{
    /**
     * Handle an incoming request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Closure(\Illuminate\Http\Request): (\Illuminate\Http\Response|\Illuminate\Http\RedirectResponse)  $next
     * @return \Illuminate\Http\Response|\Illuminate\Http\RedirectResponse
     */
    public function handle(Request $request, Closure $next, $permission)
    {
        if (!auth()->check()) {
            return response()->json([
                'success' => false,
                'message' => 'Non authentifié'
            ], 401);
        }

        if (!auth()->user()->hasPermission($permission)) {
            return response()->json([
                'success' => false,
                'message' => 'Accès non autorisé. Permissions insuffisantes.'
            ], 403);
        }

        return $next($request);
    }
}
