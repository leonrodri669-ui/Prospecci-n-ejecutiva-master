<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\LoginRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;
use App\Services\AuditoriaService;

class AuthenticatedSessionController extends Controller
{
    /**
     * Mostrar la pantalla de login.
     */
    public function create(): View
    {
        return view('auth.login');
    }

    /**
     * Procesar login.
     */
    public function store(LoginRequest $request): RedirectResponse
    {
        $request->authenticate();

        $user = Auth::user();

        /*
        |--------------------------------------------------------------------------
        | 2FA activo
        |--------------------------------------------------------------------------
        */

        if ($user->google2fa_enabled && $user->google2fa_confirmed_at) {

            $request->session()->put(
                '2fa_pending_user_id',
                $user->id
            );

            $request->session()->put(
                '2fa_remember',
                $request->boolean('remember')
            );

            $request->session()->put(
                '2fa_intended_url',
                $request->session()->get(
                    'url.intended',
                    route('dashboard')
                )
            );

            /*
            |--------------------------------------------------------------------------
            | Todavía no damos acceso al sistema.
            |--------------------------------------------------------------------------
            */

            Auth::logout();

            return redirect()->route('two-factor.challenge');
        }

        /*
        |--------------------------------------------------------------------------
        | Usuario sin 2FA
        |--------------------------------------------------------------------------
        */

        $request->session()->regenerate();

        return redirect()->intended(
            route('dashboard', absolute: false)
        );
    }

    /**
     * Cerrar sesión.
     */
    public function destroy(Request $request): RedirectResponse
    {
        $user = Auth::user();

        AuditoriaService::log('LOGOUT_WEB', [
            'email' => $user?->email,
            'nombre' => $user?->name,
        ]);

        Auth::guard('web')->logout();

        $request->session()->invalidate();

        $request->session()->regenerateToken();

        // Después de cerrar sesión, enviar al formulario de inicio de sesión.
        return redirect()->route('login');
    }
}
