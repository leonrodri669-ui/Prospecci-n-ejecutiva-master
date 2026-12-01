<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\EmpresaController;
use App\Http\Controllers\ClienteController;
use App\Http\Controllers\ProyectoController;
use App\Http\Controllers\ActividadController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\CronogramaController;
use App\Http\Controllers\TwoFactorWebController;
use App\Http\Controllers\ProgramacionProyectoController;
use App\Http\Controllers\CicloProyectoController;
use App\Http\Controllers\Api\NotificacionController;
use App\Http\Controllers\NotificacionWebController;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', [DashboardController::class, 'index'])
    ->middleware(['auth'])
    ->name('dashboard');

/*
|--------------------------------------------------------------------------
| Challenge 2FA
|--------------------------------------------------------------------------
*/

Route::get('/two-factor-challenge', [
    TwoFactorWebController::class,
    'challenge'
])->name('two-factor.challenge');

Route::post('/two-factor-challenge', [
    TwoFactorWebController::class,
    'verifyChallenge'
])->name('two-factor.challenge.verify');

Route::middleware('auth')->group(function () {

    /*
    |--------------------------------------------------------------------------
    | Perfil
    |--------------------------------------------------------------------------
    */

    Route::get('/profile', [
        ProfileController::class,
        'edit'
    ])->name('profile.edit');

    Route::patch('/profile', [
        ProfileController::class,
        'update'
    ])->name('profile.update');

    Route::delete('/profile', [
        ProfileController::class,
        'destroy'
    ])->name('profile.destroy');

    /*
    |--------------------------------------------------------------------------
    | Recursos principales
    |--------------------------------------------------------------------------
    */

    Route::resource('empresas', EmpresaController::class);

    Route::resource('clientes', ClienteController::class);

    Route::resource('proyectos', ProyectoController::class);

    /*
    |--------------------------------------------------------------------------
    | Programaciones de evaluaciones
    |--------------------------------------------------------------------------
    */

    Route::prefix('proyectos/{proyecto}/programaciones')
        ->name('proyectos.programaciones.')
        ->controller(ProgramacionProyectoController::class)
        ->middleware('admin')
        ->group(function () {

            Route::get('/', 'index')->name('index');

            Route::get('/crear', 'create')->name('create');

            Route::post('/', 'store')->name('store');

            Route::get('/{programacion}/editar', 'edit')
                ->name('edit');

            Route::put('/{programacion}', 'update')
                ->name('update');

            Route::patch('/{programacion}/estado', 'actualizarEstado')
                ->name('estado');

            Route::get('/{programacion}/previsualizar', 'preview')
                ->name('preview');

            Route::post('/{programacion}/generar', 'generate')
                ->name('generate');
        });

    /*
    |--------------------------------------------------------------------------
    | Estados de ciclos de evaluación
    |--------------------------------------------------------------------------
    */

    Route::patch(
        '/ciclos/{ciclo}/suspender',
        [CicloProyectoController::class, 'suspender']
    )->name('ciclos.suspender');

    Route::patch(
        '/ciclos/{ciclo}/reanudar',
        [CicloProyectoController::class, 'reanudar']
    )->name('ciclos.reanudar');

    /*
    |--------------------------------------------------------------------------
    | Actividades
    |--------------------------------------------------------------------------
    */

    Route::resource('actividades', ActividadController::class)
        ->parameters([
            'actividades' => 'actividad'
        ]);

    Route::patch(
        '/actividades/{actividad}/avance',
        [ActividadController::class, 'actualizarAvance']
    )->name('actividades.avance.update');

    Route::patch(
        '/ciclos/{ciclo}/responsable',
        [CicloProyectoController::class, 'actualizarResponsable']
    )->name('ciclos.responsable.update');

    /*
    |--------------------------------------------------------------------------
    | Cronograma
    |--------------------------------------------------------------------------
    */

    Route::get('/cronograma', [
        CronogramaController::class,
        'index'
    ])->name('cronograma.index');

    /*
    |--------------------------------------------------------------------------
    | Configuración 2FA
    |--------------------------------------------------------------------------
    */

    Route::post('/profile/two-factor/setup', [
        TwoFactorWebController::class,
        'setup'
    ])->name('profile.two-factor.setup');

    Route::post('/profile/two-factor/enable', [
        TwoFactorWebController::class,
        'enable'
    ])->name('profile.two-factor.enable');

    Route::post('/profile/two-factor/disable', [
        TwoFactorWebController::class,
        'disable'
    ])->name('profile.two-factor.disable');


    /*
    |--------------------------------------------------------------------------
    | Notificaciones web
    |--------------------------------------------------------------------------
    */

    Route::prefix('notificaciones')
        ->name('notificaciones.web.')
        ->controller(NotificacionController::class)
        ->group(function () {

            // Listar notificaciones.
            // Datos JSON para el panel desplegable de la campana.
            Route::get('/datos', 'index')
                ->name('datos');

            // Consultar no leídas.
            Route::get('/no-leidas', 'noLeidas')
                ->name('no-leidas');

            // Marcar todas como leídas.
            Route::patch('/leer-todas', 'marcarTodasLeidas')
                ->name('leer-todas');

            // Eliminar notificaciones leídas.
            Route::delete('/leidas', 'eliminarLeidas')
                ->name('eliminar-leidas');

            // Marcar una notificación como leída.
            Route::patch('/{notificacion}/leer', 'marcarLeida')
                ->name('leer');

            // Eliminar una notificación.
            Route::delete('/{notificacion}', 'eliminar')
                ->name('eliminar');
                
        });


        // Historial completo de notificaciones.
        Route::get('/notificaciones', [
            NotificacionWebController::class,
            'index'
        ])->name('notificaciones.web.index');

});

require __DIR__.'/auth.php';
