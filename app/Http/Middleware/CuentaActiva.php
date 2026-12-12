<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CuentaActiva
{
    /** Una cuenta desactivada pierde el acceso aunque tenga una sesión iniciada. */
    public function handle(Request $request, Closure $next)
    {
        if (!$request->user()?->activo) {
            Auth::logout();
            $request->session()->invalidate();
            $request->session()->regenerateToken();
            return redirect()->route('login')->withErrors(['email' => 'Su cuenta está desactivada. Consulte a administración.']);
        }
        return $next($request);
    }
}
