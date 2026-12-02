<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class RoleMiddleware
{
    public function handle(Request $request, Closure $next, string ...$roles): Response
    {
        $user = $request->user();
        $loginRoute = $request->is('admin', 'admin/*') ? 'admin.login' : 'login';
        if (! $user) {
            return redirect()->route($loginRoute);
        }
        if (! $user->is_active) {
            auth()->logout();
            return redirect()->route($loginRoute)->withErrors(['email' => 'Your account has been deactivated. Contact the Owner.']);
        }
        if (! empty($roles) && ! in_array($user->role, $roles, true)) {
            abort(403, 'You do not have permission to access this section. Required role: ' . implode(', ', $roles) . '.');
        }
        return $next($request);
    }
}
