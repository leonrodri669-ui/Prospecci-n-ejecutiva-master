<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Services\AuditoriaService;
use App\Services\TwoFactorService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;

class TwoFactorController extends Controller
{
    protected TwoFactorService $twoFactorService;

    public function __construct(TwoFactorService $twoFactorService)
    {
        $this->twoFactorService = $twoFactorService;
    }

    /**
     * Preparar la configuración de 2FA.
     */
    public function setup(Request $request)
    {
        $user = $request->user();

        if ($user->google2fa_enabled) {
            AuditoriaService::log('2FA_SETUP_RECHAZADO', [
                'usuario_id' => $user->id,
                'email' => $user->email,
                'motivo' => '2FA ya activo',
            ]);

            return response()->json([
                'message' => 'La autenticación de dos factores ya está activa.',
            ], 422);
        }

        $secret = $this->twoFactorService->prepare($user);

        $qrCodeUrl = $this->twoFactorService->getQrCodeUrl(
            $user,
            $secret
        );

        AuditoriaService::log('2FA_SETUP', [
            'usuario_id' => $user->id,
            'email' => $user->email,
        ]);

        return response()->json([
            'message' => 'Configuración de 2FA preparada.',
            'secret' => $secret,
            'qr_code_url' => $qrCodeUrl,
        ]);
    }

    /**
     * Confirmar y activar 2FA.
     */
    public function enable(Request $request)
    {
        $request->validate([
            'code' => ['required', 'digits:6'],
        ]);

        $user = $request->user();

        if ($user->google2fa_enabled) {
            return response()->json([
                'message' => 'La autenticación de dos factores ya está activa.',
            ], 422);
        }

        if (!$user->google2fa_secret) {
            return response()->json([
                'message' => 'Primero debes iniciar la configuración de 2FA.',
            ], 422);
        }

        $valid = $this->twoFactorService->verifyCode(
            $user->google2fa_secret,
            $request->code
        );

        if (!$valid) {
            AuditoriaService::security('2FA_ACTIVACION_FALLIDA', 'warning', [
                'usuario_id' => $user->id,
                'email' => $user->email,
            ]);

            return response()->json([
                'message' => 'El código 2FA es incorrecto.',
            ], 422);
        }

        $this->twoFactorService->enable($user);

        AuditoriaService::log('2FA_ACTIVADO', [
            'usuario_id' => $user->id,
            'email' => $user->email,
        ]);

        return response()->json([
            'message' => 'Autenticación de dos factores activada correctamente.',
        ]);
    }

    /**
     * Desactivar 2FA.
     */
    public function disable(Request $request)
    {
        $request->validate([
            'code' => ['required', 'digits:6'],
        ]);

        $user = $request->user();

        if (!$user->google2fa_enabled) {
            return response()->json([
                'message' => 'La autenticación de dos factores no está activa.',
            ], 422);
        }

        if (!$user->google2fa_secret) {
            return response()->json([
                'message' => 'No existe una configuración 2FA válida.',
            ], 422);
        }

        $valid = $this->twoFactorService->verifyCode(
            $user->google2fa_secret,
            $request->code
        );

        if (!$valid) {
            AuditoriaService::security('2FA_DESACTIVACION_FALLIDA', 'warning', [
                'usuario_id' => $user->id,
                'email' => $user->email,
            ]);

            return response()->json([
                'message' => 'El código 2FA es incorrecto.',
            ], 422);
        }

        $this->twoFactorService->disable($user);

        AuditoriaService::log('2FA_DESACTIVADO', [
            'usuario_id' => $user->id,
            'email' => $user->email,
        ]);

        return response()->json([
            'message' => 'Autenticación de dos factores desactivada correctamente.',
        ]);
    }

    /**
     * Verificar challenge 2FA generado durante el login.
     */
    public function verify(Request $request)
    {
        $validated = $request->validate([
            'challenge' => ['required', 'string'],
            'code' => ['required', 'digits:6'],
        ]);

        $cacheKey = '2fa_challenge:' . $validated['challenge'];

        $userId = Cache::get($cacheKey);

        if (!$userId) {
            AuditoriaService::security('2FA_VERIFICACION_FALLIDA', 'warning', [
                'motivo' => 'Challenge inválido o expirado',
            ]);

            return response()->json([
                'message' => 'El desafío 2FA es inválido o ha expirado.',
            ], 401);
        }

        $user = User::find($userId);

        if (
            !$user ||
            !$user->google2fa_enabled ||
            !$user->google2fa_secret
        ) {
            Cache::forget($cacheKey);

            AuditoriaService::security('2FA_VERIFICACION_FALLIDA', 'warning', [
                'usuario_id' => $userId,
                'motivo' => 'Configuración 2FA inválida',
            ]);

            return response()->json([
                'message' => 'No existe una configuración 2FA válida.',
            ], 401);
        }

        $valid = $this->twoFactorService->verifyCode(
            $user->google2fa_secret,
            $validated['code']
        );

        if (!$valid) {
            AuditoriaService::security('2FA_VERIFICACION_FALLIDA', 'warning', [
                'usuario_id' => $user->id,
                'email' => $user->email,
                'motivo' => 'Código incorrecto',
            ]);

            return response()->json([
                'message' => 'El código 2FA es incorrecto.',
            ], 401);
        }

        /*
        |--------------------------------------------------------------------------
        | Challenge de un solo uso
        |--------------------------------------------------------------------------
        */

        Cache::forget($cacheKey);

        AuditoriaService::log('2FA_VERIFICACION_EXITOSA', [
            'usuario_id' => $user->id,
            'email' => $user->email,
        ]);

        /*
        |--------------------------------------------------------------------------
        | Crear token definitivo
        |--------------------------------------------------------------------------
        */

        $token = $user->createToken('api-token')->plainTextToken;

        AuditoriaService::log('LOGIN_2FA_COMPLETADO', [
            'usuario_id' => $user->id,
            'email' => $user->email,
        ]);

        return response()->json([
            'message' => 'Autenticación 2FA completada correctamente.',
            'token' => $token,
            'user' => $user,
        ]);
    }
}