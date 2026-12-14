<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

/**
 * Inicio y cierre de sesión.
 * Usa la tabla "users" que crea Laravel y bloquea por 1 minuto
 * después de 5 intentos fallidos desde el mismo correo e IP.
 */
class AuthController extends Controller
{
    private const MAX_INTENTOS = 5;

    public function mostrar()
    {
        return view('auth.login');
    }

    public function ingresar(Request $request)
    {
        $credenciales = $request->validate([
            'email' => ['required', 'email', 'max:255'],
            'password' => ['required', 'string'],
        ], [
            'email.required' => 'Ingresa tu correo electrónico.',
            'email.email' => 'El correo electrónico no tiene un formato válido.',
            'password.required' => 'Ingresa tu contraseña.',
        ]);

        $clave = Str::transliterate(Str::lower($request->input('email')).'|'.$request->ip());

        if (RateLimiter::tooManyAttempts($clave, self::MAX_INTENTOS)) {
            $segundos = RateLimiter::availableIn($clave);
            throw ValidationException::withMessages([
                'email' => "Demasiados intentos fallidos. Vuelve a intentarlo en {$segundos} segundos.",
            ]);
        }

        if (! Auth::attempt($credenciales, $request->boolean('recordar'))) {
            RateLimiter::hit($clave, 60);
            $restantes = RateLimiter::remaining($clave, self::MAX_INTENTOS);

            throw ValidationException::withMessages([
                'email' => 'El correo o la contraseña no son correctos.'
                    .($restantes > 0 ? " Te quedan {$restantes} intento(s)." : ''),
            ]);
        }

        RateLimiter::clear($clave);
        $request->session()->regenerate();

        return redirect()->intended(route('dashboard'))
            ->with('ok', '¡Bienvenido, '.Auth::user()->name.'! Iniciaste sesión como '
                .(Auth::user()->rol === 'admin' ? 'administrador.' : 'vendedor.'));
    }

    public function salir(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login')->with('ok', 'Cerraste sesión correctamente. ¡Hasta pronto!');
    }
}
