<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\EmpresaController;
use App\Http\Controllers\Api\ClienteController;
use App\Http\Controllers\Api\ProyectoController;
use App\Http\Controllers\Api\TwoFactorController;
use App\Http\Controllers\Api\ActividadController;
use App\Http\Controllers\Api\CicloProyectoController;
use App\Http\Controllers\Api\CatalogoController;
use App\Http\Controllers\Api\NotificacionController;

/*
|--------------------------------------------------------------------------
| Rutas públicas
|--------------------------------------------------------------------------
*/

Route::get('/test', function () {
    return response()->json([
        'message' => 'API funcionando correctamente',
    ]);
});

Route::post('/login', [AuthController::class, 'login'])
    ->middleware('throttle:login');

/*
|--------------------------------------------------------------------------
| Verificación 2FA
|--------------------------------------------------------------------------
*/

Route::post('/2fa/verify', [TwoFactorController::class, 'verify'])
    ->middleware('throttle:2fa');

/*
|--------------------------------------------------------------------------
| Rutas protegidas con Sanctum + rate limit general
|--------------------------------------------------------------------------
*/

Route::middleware([
    'auth:sanctum',
    'throttle:60,1',
])
    ->name('api.')
    ->group(function () {

        /*
        |--------------------------------------------------------------------------
        | Actividades
        |--------------------------------------------------------------------------
        */

        Route::apiResource('actividades', ActividadController::class)
            ->parameters([
                'actividades' => 'actividad',
            ]);

        Route::patch(
            'actividades/{actividad}/avance',
            [ActividadController::class, 'actualizarAvance']
        )->name('actividades.avance.update');

        /*
        |--------------------------------------------------------------------------
        | Ciclos de evaluación
        |--------------------------------------------------------------------------
        */

        Route::patch(
            'ciclos/{ciclo}/suspender',
            [CicloProyectoController::class, 'suspender']
        )->name('ciclos.suspender');

        Route::patch(
            'ciclos/{ciclo}/reanudar',
            [CicloProyectoController::class, 'reanudar']
        )->name('ciclos.reanudar');

        /*
        |--------------------------------------------------------------------------
        | Autenticación
        |--------------------------------------------------------------------------
        */

        Route::post('/logout', [AuthController::class, 'logout']);

        Route::get('/user', function (Request $request) {
            return response()->json([
                'user' => $request->user(),
            ]);
        });

        /*
        |--------------------------------------------------------------------------
        | Empresas
        |--------------------------------------------------------------------------
        */

        Route::apiResource('empresas', EmpresaController::class);

        /*
        |--------------------------------------------------------------------------
        | Clientes
        |--------------------------------------------------------------------------
        */

        Route::apiResource('clientes', ClienteController::class);

        /*
        |--------------------------------------------------------------------------
        | Proyectos
        |--------------------------------------------------------------------------
        */

        Route::apiResource('proyectos', ProyectoController::class);

        /*
        |--------------------------------------------------------------------------
        | Notificaciones
        |--------------------------------------------------------------------------
        */

        Route::prefix('notificaciones')
            ->name('notificaciones.')
            ->controller(NotificacionController::class)
            ->group(function () {

                // Listar todas las notificaciones del usuario.
                Route::get('/', 'index')
                    ->name('index');

                // Consultar únicamente las no leídas.
                Route::get('/no-leidas', 'noLeidas')
                    ->name('no-leidas');

                // Marcar todas como leídas.
                Route::patch('/leer-todas', 'marcarTodasLeidas')
                    ->name('leer-todas');

                // Eliminar todas las notificaciones leídas.
                Route::delete('/leidas', 'eliminarLeidas')
                    ->name('eliminar-leidas');

                // Marcar una notificación específica como leída.
                Route::patch('/{notificacion}/leer', 'marcarLeida')
                    ->name('leer');

                // Eliminar una notificación específica.
                Route::delete('/{notificacion}', 'eliminar')
                    ->name('eliminar');
            });


        /*
        |--------------------------------------------------------------------------
        | Catálogos para formularios Android
        |--------------------------------------------------------------------------
        */

        Route::get(
            '/catalogos/formularios',
            [CatalogoController::class, 'formularios']
        )->name('catalogos.formularios');

        /*
        |--------------------------------------------------------------------------
        | Configuración 2FA
        |--------------------------------------------------------------------------
        */

        Route::post('/2fa/setup', [TwoFactorController::class, 'setup'])
            ->middleware('throttle:2fa-actions');

        Route::post('/2fa/enable', [TwoFactorController::class, 'enable'])
            ->middleware('throttle:2fa-actions');

        Route::post('/2fa/disable', [TwoFactorController::class, 'disable'])
            ->middleware('throttle:2fa-actions');
    });
