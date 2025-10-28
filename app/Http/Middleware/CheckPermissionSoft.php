<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CheckPermissionSoft
{
    /**
     * Handle an incoming request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Closure  $next
     * @param  string  $permission
     * @return mixed
     */
    public function handle(Request $request, Closure $next, string $permission)
    {
        // Si l'utilisateur n'est pas connecté, rediriger vers login
        if (!Auth::check()) {
            return redirect()->route('login');
        }

        // Vérifier si l'utilisateur a la permission
        $user = Auth::user();
        
        // Charger les relations nécessaires
        $user->load('roles.permissions');
        
        // Si l'utilisateur n'a pas la permission, ajouter un message d'avertissement
        if (!$user->hasPermissionTo($permission)) {
            $request->session()->flash('warning', "Vous n'avez pas les permissions nécessaires pour cette action. Contactez un administrateur.");
        }

        return $next($request);
    }
}
