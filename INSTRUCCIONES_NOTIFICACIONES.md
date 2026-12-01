# Integración de notificaciones automáticas - Laravel

Este paquete añade la generación automática de notificaciones al sistema Laravel. Reutiliza la tabla `notifications` y la clase `NotificacionSistema` existentes; no crea una segunda tabla para Android.

## Archivos incluidos

- `app/Services/NotificacionService.php`: servicio central y regla de destinatarios.
- `app/Services/CicloProyectoService.php`: dispara avisos por fases al 100%, ciclo suspendido/reanudado y evaluación finalizada.
- `app/Http/Controllers/ActividadController.php` y `app/Http/Controllers/Api/ActividadController.php`: disparan avisos por actividad manual nueva, completada y cancelada.
- `app/Http/Controllers/Api/NotificacionController.php`: agrega filtros por estado y búsqueda, además de contadores.
- `app/Models/User.php` y la migración `2026_11_30_120000_add_rol_to_users_table.php`: incorporan el rol explícito.
- `resources/views/partials/navbar.blade.php`: muestra el rol real del usuario, no una etiqueta fija.
- `tests/Feature/NotificacionesAutomaticasTest.php`: pruebas de destinatarios y transiciones.

## Regla de destinatarios

Cada evento de un proyecto se envía únicamente a:

1. `consultor_front_id` del proyecto.
2. `consultor_back_id` del proyecto.
3. Usuarios con `users.rol = 'administrador'`.

Los usuarios asignados dos veces o que también sean administradores reciben una sola copia del mismo evento. La migración asigna `consultor` como valor predeterminado a todos los usuarios existentes; ningún usuario se convierte en administrador automáticamente.

## Aplicación en el contenedor

Copia los archivos del ZIP respetando sus rutas dentro de la raíz del proyecto Laravel. Este ZIP no incluye una migración para `users.rol`, para evitar intentar crear por segunda vez la columna que ya agregaste. Después ejecuta:

```powershell
docker compose -p prospeccion-ejecutiva-master exec app php artisan migrate
docker compose -p prospeccion-ejecutiva-master exec app php artisan optimize:clear
```

## Asignar la cuenta administradora

Primero consulta las cuentas existentes:

```powershell
docker compose -p prospeccion-ejecutiva-master exec app php artisan tinker
```

Dentro de Tinker:

```php
App\Models\User::query()->select('id', 'name', 'email', 'rol')->get();
```

Después asigna el rol a la cuenta correcta sustituyendo el correo de ejemplo por el correo real:

```php
$admin = App\Models\User::where('email', 'TU_CORREO_ADMIN@DOMINIO.COM')->firstOrFail();
$admin->update(['rol' => 'administrador']);
```

Para cambiar una cuenta de administrador a consultor:

```php
$admin->update(['rol' => 'consultor']);
```

## Eventos cubiertos

| Evento | Condición para generar el aviso |
|---|---|
| Actividad manual nueva | Se crea una actividad sin ciclo automático. |
| Actividad completada | El estado cambia a `Completado`. |
| Actividad cancelada | El estado cambia a `Cancelado`. |
| Fase completada | El porcentaje pasa de menos de 100 a 100. |
| Ciclo suspendido | El estado cambia a `suspendido`. |
| Ciclo reanudado | El ciclo estaba suspendido y se reanuda. |
| Evaluación completada | Planeación, Ejecución y Reporteo están al 100% y el ciclo pasa a `finalizado`. |

Guardar otra vez el mismo porcentaje de 100 o el mismo estado no vuelve a disparar el evento. Al finalizar la última fase, se generan dos avisos distintos: uno por completar la fase y otro por completar la evaluación.

## API para Android

Se conservan los endpoints ya existentes. `GET /api/notificaciones` ahora acepta:

- `estado=todas`, `estado=no_leidas` o `estado=leidas`.
- `buscar=texto` para buscar en título y mensaje.
- `per_page=20` y `page=1` para paginación.

La respuesta mantiene `data`, `unread_count` y `pagination`; además incluye `counts` y `filters`.

## Pruebas

En el contenedor del proyecto:

```powershell
docker compose -p prospeccion-ejecutiva-master exec app php artisan test --filter=NotificacionesAutomaticasTest
```

La integración de este paquete cubre el backend y deja lista la API compartida. La interfaz del centro de notificaciones Android y las notificaciones push del sistema (FCM) son fases separadas; FCM no está incluido en este cambio.
