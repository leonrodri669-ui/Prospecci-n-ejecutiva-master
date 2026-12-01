<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Services\AuditoriaService;
use App\Services\TwoFactorService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;


class TwoFactorWebController extends Controller
{
    protected TwoFactorService $twoFactorService;

    public function __construct(TwoFactorService $twoFactorService)
    {
        $this->twoFactorService = $twoFactorService;
    }

    /**
     * Mostrar la pantalla de configuración de 2FA.
     */
    public function setup(Request $request): RedirectResponse
    {
        $user = $request->user();

        if ($user->google2fa_enabled) {
            return redirect()
                ->route('profile.edit')
                ->with(
                    '2fa_error',
                    'La autenticación de dos factores ya está activada.'
                );
        }

        if (!$user->google2fa_secret) {
            $secret = $this->twoFactorService->prepare($user);
        } else {
            $secret = $user->google2fa_secret;
        }

        $qrCodeUrl = $this->twoFactorService->getQrCodeImageDataUri(
        $user,
        $secret
        );

        return redirect()
            ->route('profile.edit')
            ->with('2fa_setup', true)
            ->with('2fa_secret', $secret)
            ->with('2fa_qr_code_url', $qrCodeUrl);
    }

    /**
     * Activar 2FA desde la interfaz web.
     */
    public function enable(Request $request): RedirectResponse
    {
        $request->validate([
            'code' => ['required', 'digits:6'],
        ]);

        $user = $request->user();

        if ($user->google2fa_enabled) {
            return back()->with(
                'status',
                '2FA ya está activado.'
            );
        }

        if (!$user->google2fa_secret) {
            return back()->withErrors([
                'code' => 'Primero debes iniciar la configuración de 2FA.',
            ]);
        }

        if (!$this->twoFactorService->verifyCode(
            $user->google2fa_secret,
            $request->code
        )) {
            return back()->withErrors([
                'code' => 'El código 2FA es incorrecto.',
            ]);
        }

        $this->twoFactorService->enable($user);

        return redirect()
            ->route('profile.edit')
            ->with(
                'status',
                '2FA activado correctamente.'
            );
    }

    /**
     * Desactivar 2FA desde la interfaz web.
     */
    public function disable(Request $request): RedirectResponse
    {
        $request->validate([
            'code' => ['required', 'digits:6'],
        ]);

        $user = $request->user();

        if (!$user->google2fa_enabled) {
            return back()->withErrors([
                'code' => '2FA no está activado.',
            ]);
        }

        if (!$this->twoFactorService->verifyCode(
            $user->google2fa_secret,
            $request->code
        )) {
            return back()->withErrors([
                'code' => 'El código 2FA es incorrecto.',
            ]);
        }

        $this->twoFactorService->disable($user);

        return redirect()
            ->route('profile.edit')
            ->with(
                'status',
                '2FA desactivado correctamente.'
            );
    }

    /**
     * Mostrar desafío 2FA después del login.
     */
    public function challenge(Request $request): View|RedirectResponse
    {
        if (!$request->session()->has('2fa_pending_user_id')) {
            return redirect()->route('login');
        }

        return view('auth.two-factor-challenge');
    }

    /**
     * Verificar código 2FA durante login.
     */
    public function verifyChallenge(Request $request): RedirectResponse
    {
        $request->validate([
            'code' => ['required', 'digits:6'],
        ]);

        $userId = $request->session()->get(
            '2fa_pending_user_id'
        );

        if (!$userId) {
            return redirect()->route('login');
        }

        $user = User::find($userId);

        if (
            !$user ||
            !$user->google2fa_enabled ||
            !$user->google2fa_secret
        ) {
            $request->session()->forget([
                '2fa_pending_user_id',
                '2fa_remember',
                '2fa_intended_url',
            ]);

            return redirect()->route('login');
        }

        /*
        |--------------------------------------------------------------------------
        | Rate limiting específico para usuario + IP
        |--------------------------------------------------------------------------
        */

        $key = 'web-2fa:' . $request->ip() . ':' . $userId;

        if (RateLimiter::tooManyAttempts($key, 5)) {
            throw ValidationException::withMessages([
                'code' => 'Demasiados intentos. Intenta nuevamente más tarde.',
            ]);
        }

        /*
        |--------------------------------------------------------------------------
        | Verificar código TOTP
        |--------------------------------------------------------------------------
        */

        $valid = $this->twoFactorService->verifyCode(
            $user->google2fa_secret,
            $request->code
        );

        if (!$valid) {
            RateLimiter::hit($key, 60);

            throw ValidationException::withMessages([
                'code' => 'El código 2FA es incorrecto.',
            ]);
        }

        RateLimiter::clear($key);

        /*
        |--------------------------------------------------------------------------
        | Recuperar datos temporales del login
        |--------------------------------------------------------------------------
        */

        $remember = $request->session()->pull(
            '2fa_remember',
            false
        );

        $intendedUrl = $request->session()->pull(
            '2fa_intended_url',
            route('dashboard')
        );

        $request->session()->forget(
            '2fa_pending_user_id'
        );

        /*
        |--------------------------------------------------------------------------
        | Login definitivo
        |--------------------------------------------------------------------------
        */

        Auth::login($user, $remember);

        $request->session()->regenerate();

        /*
        |--------------------------------------------------------------------------
        | Auditoría de login web con 2FA
        |--------------------------------------------------------------------------
        */

        AuditoriaService::log('LOGIN_EXITOSO_WEB', [
            'email' => $user->email,
            'nombre' => $user->name,
            '2fa' => true,
        ]);

        return redirect()->to($intendedUrl);
    }
}