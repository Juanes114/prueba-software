<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class Role
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    
    public function handle(Request $request, Closure $next, ...$roles)
    {
        $user = $request->user();

        if (!$user || !$user->role) {
            return redirect()->route('login');
        }

        $userRole = strtolower($user->role->label);
        $allowedRoles = explode('|', strtolower(implode('|', $roles)));

        if (!in_array($userRole, $allowedRoles)) {
            // Si es empleado, mandarlo a su panel
            if ($userRole === 'employee') {
                return redirect()->route('products.index');
            }
            // Si es usuario regular, mandarlo a la tienda
            if ($userRole === 'user') {
                return redirect()->route('shop.index');
            }
            // Cualquier otro caso
            return redirect()->route('login');
        }

        return $next($request);
    }
}