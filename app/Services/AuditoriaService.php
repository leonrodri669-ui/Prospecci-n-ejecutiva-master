<?php

namespace App\Services;

use Illuminate\Support\Facades\Log;

class AuditoriaService
{
    public static function log(
        string $event,
        array $context = []
    ): void {
        Log::channel('audit')->info($event, array_merge([
            'usuario_id' => auth()->id(),
            'ip' => request()->ip(),
            'metodo' => request()->method(),
            'url' => request()->fullUrl(),
            'user_agent' => request()->userAgent(),
            'timestamp' => now()->toIso8601String(),
        ], $context));
    }

    public static function security(
        string $event,
        string $level = 'info',
        array $context = []
    ): void {
        Log::channel('audit')->log(
            $level,
            $event,
            array_merge([
                'usuario_id' => auth()->id(),
                'ip' => request()->ip(),
                'metodo' => request()->method(),
                'url' => request()->fullUrl(),
                'user_agent' => request()->userAgent(),
                'timestamp' => now()->toIso8601String(),
            ], $context)
        );
    }
}