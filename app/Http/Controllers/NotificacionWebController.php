<?php

namespace App\Http\Controllers;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Illuminate\View\View;

class NotificacionWebController extends Controller
{
    /**
     * Mostrar el historial de notificaciones del usuario autenticado.
     */
    public function index(Request $request): View
    {
        $usuario = $request->user();

        // Filtro de estado.
        $estado = $request->query('estado', 'todas');

        if (!in_array($estado, ['todas', 'no_leidas', 'leidas'], true)) {
            $estado = 'todas';
        }

        // Búsqueda por título o mensaje.
        $busqueda = trim((string) $request->query('buscar', ''));

        // Consulta limitada a las notificaciones del usuario autenticado.
        $consulta = $usuario->notifications()->latest();

        if ($estado === 'no_leidas') {
            $consulta->whereNull('read_at');
        } elseif ($estado === 'leidas') {
            $consulta->whereNotNull('read_at');
        }

        if ($busqueda !== '') {
            $consulta->where(function (Builder $query) use ($busqueda) {
                $query->where(
                    'data->titulo',
                    'like',
                    '%' . $busqueda . '%'
                )->orWhere(
                    'data->mensaje',
                    'like',
                    '%' . $busqueda . '%'
                );
            });
        }

        // Paginación de 15 registros por página.
        $notificaciones = $consulta
            ->paginate(15)
            ->withQueryString();

        return view('notificaciones.index', [
            'notificaciones' => $notificaciones,
            'estado' => $estado,
            'busqueda' => $busqueda,

            'totalNotificaciones' => $usuario
                ->notifications()
                ->count(),

            'noLeidas' => $usuario
                ->unreadNotifications()
                ->count(),

            'leidas' => $usuario
                ->readNotifications()
                ->count(),
        ]);
    }
}
