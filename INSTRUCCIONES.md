# Parche Laravel: resumen semanal por fecha de creación

## Alcance

Este parche corrige exclusivamente el resumen semanal del dashboard web.

- Cuenta ciclos automáticos desde `ciclos_proyecto.created_at`, una sola vez por ciclo.
- Cuenta actividades manuales desde `actividades.created_at`, filtrando `ciclo_proyecto_id IS NULL`.
- Agrupa de lunes a domingo por `America/Mexico_City` (configurable mediante `DASHBOARD_TIMEZONE`).
- Convierte los límites de la semana a la zona horaria de almacenamiento configurada en `app.timezone` antes de consultar MySQL.
- Usa un intervalo semiabierto: lunes 00:00 incluido y lunes siguiente 00:00 excluido.
- Recalcula el resumen en cada petición del dashboard; no usa cron, caché ni tabla acumulada.

No modifica ciclos, programación Q/S/M, actividades, notificaciones, API, rutas ni migraciones.

## Archivos

- `app/Http/Controllers/DashboardController.php`
- `resources/views/components/dashboard/project-table.blade.php`
- `config/dashboard.php`
- `.env.example` (solo documenta `DASHBOARD_TIMEZONE`)
- `tests/Feature/DashboardWeeklySummaryTest.php` (prueba de límites y conteo)

## Instalación

Extraer el ZIP en la raíz del proyecto Laravel, conservando las carpetas y aceptando reemplazar los archivos.

En la raíz del proyecto ejecutar:

```powershell
docker compose -p prospeccion-ejecutiva-master exec app php artisan optimize:clear --no-interaction
```

Comprobar sintaxis:

```powershell
docker compose -p prospeccion-ejecutiva-master exec app php -l app/Http/Controllers/DashboardController.php
docker compose -p prospeccion-ejecutiva-master exec app php -l config/dashboard.php
```

No ejecutar migraciones: este parche no agrega ni modifica tablas.

## Configuración de zona horaria

`config/dashboard.php` usa `America/Mexico_City` por defecto. Si se desea explicitar en el `.env` real:

```dotenv
DASHBOARD_TIMEZONE=America/Mexico_City
```

Después de cambiar el `.env`, ejecutar `php artisan optimize:clear`.

## Validación esperada

En una semana donde se creen cuatro ciclos y ninguna actividad manual, el resumen debe mostrar 4 registros creados, 4 ciclos y 0 manuales, asignados al día local correspondiente a `created_at`.

Un ciclo con tres fases sigue contando como un solo registro. Las fases no se suman al total semanal.

La prueba PHPUnit incluida requiere que el entorno de pruebas tenga instaladas las extensiones PHP `dom`, `mbstring` y `xmlwriter`, además de las dependencias de desarrollo de Composer. El contenedor de producción puede estar construido con `composer install --no-dev`, por lo que no necesariamente tiene `artisan test` disponible.
