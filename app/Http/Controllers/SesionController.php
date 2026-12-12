<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Validation\ValidationException;

/** Gestiona el acceso del personal y el cierre seguro de sesión. */
class SesionController extends Controller
{
    public function iniciar(Request $request)
    {
        $datos = $request->validate(['email' => 'required|email|max:255', 'password' => 'required|string']);
        $clave = 'acceso:'.hash('sha256', strtolower($datos['email']).'|'.$request->ip());
        if (RateLimiter::tooManyAttempts($clave, 5)) {
            throw ValidationException::withMessages(['email' => 'Espere un minuto antes de volver a intentar.']);
        }
        if (!Auth::attempt($datos + ['activo' => true])) {
            RateLimiter::hit($clave, 60);
            throw ValidationException::withMessages(['email' => 'Revise sus credenciales o consulte si su cuenta está activa.']);
        }
        RateLimiter::clear($clave);
        $request->session()->regenerate();
        return redirect()->intended(route('panel'));
    }

    public function cerrar(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect()->route('login');
    }
}
