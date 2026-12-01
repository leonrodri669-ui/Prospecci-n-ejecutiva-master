<?php

namespace App\Services;

use App\Models\User;
use PragmaRX\Google2FA\Google2FA;
use BaconQrCode\Renderer\ImageRenderer;
use BaconQrCode\Renderer\Image\SvgImageBackEnd;
use BaconQrCode\Renderer\RendererStyle\RendererStyle;
use BaconQrCode\Writer;

class TwoFactorService
{
    protected Google2FA $google2fa;

    public function __construct()
    {
        $this->google2fa = new Google2FA();
    }

    /**
     * Generar un nuevo secreto 2FA.
     */
    public function generateSecret(): string
    {
        return $this->google2fa->generateSecretKey();
    }

    /**
     * Generar la URL para configurar el autenticador.
     */
    public function getQrCodeUrl(User $user, string $secret): string
    {
        return $this->google2fa->getQRCodeUrl(
            config('app.name'),
            $user->email,
            $secret
        );
    }

    public function getQrCodeImageDataUri(User $user, string $secret): string
    {
    $qrCodeUrl = $this->getQrCodeUrl($user, $secret);

    $renderer = new ImageRenderer(
        new RendererStyle(300),
        new SvgImageBackEnd()
    );

    $writer = new Writer($renderer);

    $svg = $writer->writeString($qrCodeUrl);

    return 'data:image/svg+xml;base64,' . base64_encode($svg);
    }

    /**
     * Verificar un código TOTP.
     */
    public function verifyCode(string $secret, string $code): bool
    {
        return $this->google2fa->verifyKey(
            $secret,
            $code
        );
    }

    /**
     * Preparar la configuración de 2FA.
     */
    public function prepare(User $user): string
    {
        $secret = $this->generateSecret();

        $user->google2fa_secret = $secret;
        $user->google2fa_enabled = false;
        $user->google2fa_confirmed_at = null;

        $user->save();

        return $secret;
    }

    /**
     * Activar 2FA.
     */
    public function enable(User $user): void
    {
        $user->google2fa_enabled = true;
        $user->google2fa_confirmed_at = now();

        $user->save();

        // Revocar todos los tokens existentes.
        $user->tokens()->delete();
    }

    /**
     * Desactivar 2FA.
     */
    public function disable(User $user): void
    {
        $user->google2fa_enabled = false;
        $user->google2fa_secret = null;
        $user->google2fa_confirmed_at = null;

        $user->save();
    }
}