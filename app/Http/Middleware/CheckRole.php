<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CheckRole
{
    public function handle(Request $request, Closure $next, ...$roles)
    {
        if (Auth::check() && $this->authorizeRoles($roles)) {
            return $next($request);
        }

        abort(403, 'No tienes permiso para acceder a esta página.');
    }

    protected function authorizeRoles($roles)
    {
        $user = Auth::user();
        
        if ($user) {
            $nivelId = $user->nivel_id;

    
            foreach ($roles as $role) {
                if ($role == $nivelId) {
                    return true;
                }
            }
        }

        return false;
    }
}
