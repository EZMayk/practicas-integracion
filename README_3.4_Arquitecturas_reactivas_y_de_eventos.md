# Práctica 3.4: eventos de dominio en Laravel

Implementación individual de la guía del Grupo 02 de IS-803. Al crear una solicitud, Laravel emite `SolicitudCreada` y ejecuta dos consumidores independientes: `RegistrarAuditoria` y `NotificarResponsable`. La notificación es simulada: se guarda en SQLite y en el log; no se envía correo.

## Requisitos e instalación

PHP 8.3 o superior con SQLite, Composer 2 y Postman para las capturas.

```powershell
composer install
Copy-Item .env.example .env
New-Item -ItemType File database/database.sqlite -Force
php artisan key:generate
php artisan migrate
php artisan serve --host=127.0.0.1 --port=8000
```

En Linux/macOS usa `cp .env.example .env` y `touch database/database.sqlite`. La instalación con Composer requiere Packagist si no hay caché local. No compartas `.env`, `vendor/` ni la base local.

## Arquitectura

```text
POST /api/solicitudes
  -> validar asunto
  -> guardar solicitud y correlation_id en una transacción
  -> confirmar transacción
  -> emitir SolicitudCreada(solicitudId, fecha, correlationId)
       |-> RegistrarAuditoria -> tabla auditorias + log
       `-> NotificarResponsable -> tabla notificaciones_simuladas + log
```

El productor está en `app/Http/Controllers/SolicitudController.php`; el evento en `app/Events/SolicitudCreada.php`; los consumidores en `app/Listeners/`; el registro explícito en `app/Providers/AppServiceProvider.php`; las tablas en `database/migrations/2026_12_07_000000_create_solicitudes_y_reacciones.php`.

La llamada a `event(...)` ocurre después de que `DB::transaction(...)` retorna. La respuesta `201` incluye ambas relaciones. Una entrada inválida devuelve `422` sin guardar ni emitir el evento. Los listeners son síncronos. Despachar un evento no significa ejecutarlo en segundo plano; para ello se necesitarían `ShouldQueue`, una cola configurada y `php artisan queue:work`.

## Postman y capturas

Importa `postman/ArquitecturaEventosLaravel.postman_collection.json`. Su variable `baseUrl` apunta a `http://127.0.0.1:8000`. Las peticiones incluyen pruebas de estado y correlación.

1. Ejecuta **Crear solicitud 1**. Debe responder `201` con `id`, `correlation_id`, una auditoría y una notificación. Captura URL, cuerpo, estado y las tres correlaciones iguales. Guarda `capturas/01-solicitud-1-postman.png`.
2. Ejecuta **Crear solicitud 2**. Comprueba que su ID y correlación sean distintos. Guarda `capturas/02-solicitud-2-postman.png`.
3. Ejecuta **Consultar solicitud 1** y **Consultar solicitud 2**. Sus respuestas muestran ambas reacciones persistidas. Guarda `capturas/03-consultas-postman.png` o dos imágenes.
4. Ejecuta **Caso inválido** con `{"asunto":""}`. Debe devolver `422` y un error de `asunto`. Guarda `capturas/04-validacion-422.png`.
5. En otra terminal ejecuta `Get-Content storage/logs/laravel.log -Tail 40` (Linux/macOS: `tail -n 40 storage/logs/laravel.log`). Busca cada `correlation_id` en las líneas de auditoría y notificación. Guarda `capturas/05-logs.png`.
6. Ejecuta `php artisan test --filter=SolicitudEventoTest`. Guarda `capturas/06-pruebas.png`. La prueba `test_evento_solo_se_emite_despues_de_persistir` consulta la base durante el manejo del evento.

En Windows usa `Win + Shift + S` para capturar. Amplía el panel de respuesta de Postman, selecciona **Body / Pretty / JSON** y deja visible el `correlation_id` completo. Evita claves y tokens. Las capturas de Postman deben tomarse en tu equipo. El informe incluido contiene resultados HTTP reales, sin atribuirlos a Postman.

## Comprobación por terminal

```powershell
$headers = @{ Accept = 'application/json' }
Invoke-RestMethod http://127.0.0.1:8000/api/solicitudes -Method Post -Headers $headers -ContentType 'application/json' -Body '{"asunto":"Acceso al sistema"}'
Invoke-RestMethod http://127.0.0.1:8000/api/solicitudes -Method Post -Headers $headers -ContentType 'application/json' -Body '{"asunto":"Cambio de contraseña"}'
```

`GET /api/solicitudes/{id}` devuelve la solicitud con auditoría y notificación. Los IDs y UUID cambian en cada ejecución; `php artisan migrate:fresh` reinicia los IDs.

## Entrega

El repositorio contiene el código Laravel, este README, las pruebas y la colección de Postman. Guarda informes y archivos de entrega en `docs/`, y capturas y resultados locales en `capturas/`. Ambas carpetas quedan fuera de Git mediante `.gitignore`. Para la entrega académica, adjunta el PDF y las capturas por el medio que indique el docente. No publiques `vendor/`, `.env`, bases SQLite ni credenciales.
