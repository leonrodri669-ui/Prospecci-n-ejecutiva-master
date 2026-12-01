<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;

class NotificacionSistema extends Notification
{
    use Queueable;

    /**
     * Información que se guardará en la notificación.
     */
    protected array $datos;

    public function __construct(array $datos)
    {
        $this->datos = $datos;
    }

    /**
     * Por ahora utilizaremos el canal de base de datos.
     * Posteriormente agregaremos el canal push de Android.
     */
    public function via($notifiable): array
    {
        return ['database'];
    }

    /**
     * Estructura que recibirán la web y la aplicación Android.
     */
    public function toDatabase($notifiable): array
    {
        return [
            'titulo' => (string) (
                $this->datos['titulo'] ?? 'Notificación'
            ),

            'mensaje' => (string) (
                $this->datos['mensaje'] ?? ''
            ),

            'categoria' => (string) (
                $this->datos['categoria'] ?? 'sistema'
            ),

            'icono' => (string) (
                $this->datos['icono'] ?? 'bell'
            ),

            'prioridad' => (string) (
                $this->datos['prioridad'] ?? 'normal'
            ),

            'url' => $this->datos['url'] ?? null,

            'entidad_tipo' => $this->datos['entidad_tipo'] ?? null,

            'entidad_id' => isset($this->datos['entidad_id'])
                ? (string) $this->datos['entidad_id']
                : null,

            'metadata' => is_array($this->datos['metadata'] ?? null)
                ? $this->datos['metadata']
                : [],

            'fecha_evento' => now()->toISOString(),
        ];
    }

    /**
     * Mantiene la misma estructura cuando se utiliza toArray().
     */
    public function toArray($notifiable): array
    {
        return $this->toDatabase($notifiable);
    }
}
