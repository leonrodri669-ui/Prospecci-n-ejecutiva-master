<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Notifications\DatabaseNotification;

class NotificacionController extends Controller
{
    /**
     * Listar las notificaciones del usuario autenticado.
     */
    public function index(Request $request): JsonResponse
    {
        $usuario = $request->user();

        $porPagina = min(
            max($request->integer('per_page', 20), 1),
            100
        );

        $estado = $request->query('estado', 'todas');
        if (!in_array($estado, ['todas', 'no_leidas', 'leidas'], true)) {
            $estado = 'todas';
        }

        $busqueda = trim((string) $request->query('buscar', ''));

        $consulta = $usuario->notifications()->latest();

        if ($estado === 'no_leidas') {
            $consulta->whereNull('read_at');
        } elseif ($estado === 'leidas') {
            $consulta->whereNotNull('read_at');
        }

        if ($busqueda !== '') {
            $consulta->where(function ($query) use ($busqueda) {
                $query->where('data->titulo', 'like', '%' . $busqueda . '%')
                    ->orWhere('data->mensaje', 'like', '%' . $busqueda . '%');
            });
        }

        $notificaciones = $consulta->paginate($porPagina);

        return response()->json([
            'success' => true,
            'unread_count' => $usuario->unreadNotifications()->count(),
            'counts' => [
                'all' => $usuario->notifications()->count(),
                'unread' => $usuario->unreadNotifications()->count(),
                'read' => $usuario->readNotifications()->count(),
            ],
            'filters' => [
                'estado' => $estado,
                'buscar' => $busqueda,
            ],
            'data' => $notificaciones->getCollection()
                ->map(fn (DatabaseNotification $notificacion) =>
                    $this->formatear($notificacion)
                )
                ->values(),
            'pagination' => [
                'current_page' => $notificaciones->currentPage(),
                'per_page' => $notificaciones->perPage(),
                'total' => $notificaciones->total(),
                'last_page' => $notificaciones->lastPage(),
            ],
        ]);
    }

    /**
     * Consultar únicamente las notificaciones no leídas.
     */
    public function noLeidas(Request $request): JsonResponse
    {
        $usuario = $request->user();

        $notificaciones = $usuario
            ->unreadNotifications()
            ->latest()
            ->limit(50)
            ->get();

        return response()->json([
            'success' => true,
            'unread_count' => $usuario->unreadNotifications()->count(),

            'data' => $notificaciones
                ->map(fn (DatabaseNotification $notificacion) =>
                    $this->formatear($notificacion)
                )
                ->values(),
        ]);
    }

    /**
     * Marcar una notificación propia como leída.
     */
    public function marcarLeida(
        Request $request,
        string $notificacion
    ): JsonResponse {
        $registro = $request->user()
            ->notifications()
            ->whereKey($notificacion)
            ->firstOrFail();

        if ($registro->read_at === null) {
            $registro->markAsRead();
        }

        return response()->json([
            'success' => true,
            'message' => 'Notificación marcada como leída.',
            'unread_count' => $request->user()
                ->unreadNotifications()
                ->count(),
        ]);
    }

    /**
     * Marcar todas las notificaciones propias como leídas.
     */
    public function marcarTodasLeidas(Request $request): JsonResponse
    {
        $cantidad = $request->user()
            ->unreadNotifications()
            ->update([
                'read_at' => now(),
            ]);

        return response()->json([
            'success' => true,
            'message' => 'Notificaciones marcadas como leídas.',
            'updated' => $cantidad,
            'unread_count' => 0,
        ]);
    }

    /**
     * Eliminar una notificación propia.
     */
    public function eliminar(
        Request $request,
        string $notificacion
    ): JsonResponse {
        $registro = $request->user()
            ->notifications()
            ->whereKey($notificacion)
            ->firstOrFail();

        $registro->delete();

        return response()->json([
            'success' => true,
            'message' => 'Notificación eliminada.',
        ]);
    }

    /**
     * Eliminar todas las notificaciones ya leídas.
     */
    public function eliminarLeidas(Request $request): JsonResponse
    {
        $cantidad = $request->user()
            ->readNotifications()
            ->delete();

        return response()->json([
            'success' => true,
            'message' => 'Notificaciones leídas eliminadas.',
            'deleted' => $cantidad,
        ]);
    }

    /**
     * Estandarizar la respuesta para web y Android.
     */
    private function formatear(
        DatabaseNotification $notificacion
    ): array {
        $datos = $notificacion->data ?? [];

        return [
            'id' => (string) $notificacion->id,

            'title' => $datos['titulo'] ?? 'Notificación',

            'message' => $datos['mensaje'] ?? '',

            'category' => $datos['categoria'] ?? 'sistema',

            'icon' => $datos['icono'] ?? 'bell',

            'priority' => $datos['prioridad'] ?? 'normal',

            'url' => $datos['url'] ?? null,

            'entity_type' => $datos['entidad_tipo'] ?? null,

            'entity_id' => $datos['entidad_id'] ?? null,

            'metadata' => $datos['metadata'] ?? [],

            'event_date' => $datos['fecha_evento'] ?? null,

            'is_read' => $notificacion->read_at !== null,

            'read_at' => $notificacion->read_at?->toISOString(),

            'created_at' => $notificacion->created_at?->toISOString(),
        ];
    }
}
