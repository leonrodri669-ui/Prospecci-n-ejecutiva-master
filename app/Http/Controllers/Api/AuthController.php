<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use App\Services\AuditoriaService;

class AuthController extends Controller
{
    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required'],
        ]);

        $user = User::where('email', $credentials['email'])->first();

        if (!$user || !Hash::check($credentials['password'], $user->password)) {

            AuditoriaService::security('LOGIN_FALLIDO', 'warning', [
                'email_intento' => $credentials['email'],
            ]);

            return response()->json([
                'message' => 'Las credenciales son incorrectas.'
            ], 401);
        }

        /*
        |--------------------------------------------------------------------------
        | Usuario con 2FA activado
        |--------------------------------------------------------------------------
        */

        AuditoriaService::log('LOGIN_CREDENCIALES_VALIDAS', [
            'usuario_id' => $user->id,
            'email' => $user->email,
        ]);

        if ($user->google2fa_enabled && $user->google2fa_confirmed_at) {

            $challenge = Str::random(64);

            Cache::put(
                '2fa_challenge:' . $challenge,
                $user->id,
                now()->addMinutes(5)
            );

            return response()->json([
                'message' => 'Se requiere autenticación de dos factores.',
                'requires_2fa' => true,
                'challenge' => $challenge,
            ]);
        }

        /*
        |--------------------------------------------------------------------------
        | Usuario sin 2FA
        |--------------------------------------------------------------------------
        */

        AuditoriaService::log('LOGIN_EXITOSO', [
            'usuario_id' => $user->id,
            'email' => $user->email,
        ]);

        $token = $user->createToken('api-token')->plainTextToken;

        return response()->json([
            'message' => 'Login exitoso.',
            'requires_2fa' => false,
            'token' => $token,
            'user' => $user,
        ]);
    }

    public function logout(Request $request)
    {
        AuditoriaService::log('LOGOUT', [
            'usuario_id' => $request->user()->id,
            'email' => $request->user()->email,
        ]);

        $request->user()->currentAccessToken()->delete();

        return response()->json([
            'message' => 'Logout exitoso.'
        ]);
    }
}