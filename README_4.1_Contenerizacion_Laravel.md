# Práctica 4.1: dos instancias de una API Laravel en Docker

Trabajo individual de Maykel Josue Menendez Velez. La prueba ejecuta la misma imagen dos veces. Cada contenedor escucha en el puerto interno 8000; el equipo anfitrión publica los puertos 8001 y 8002.

## 1. Comprobación previa fuera de Docker

Con PHP 8.3 y Composer instalados, desde la raíz del proyecto inicia el servidor en PowerShell:

```powershell
php artisan serve --host=127.0.0.1 --port=8000
```

En Postman, importa `postman/HealthDosContenedores.postman_collection.json`, abre **01 Salud local** y pulsa **Send**. Deben verse la URL `http://127.0.0.1:8000/api/health`, el estado **200 OK** y el cuerpo `{"status":"ok"}`. Toma la captura `capturas/01-health-local-postman.png` con la URL, el estado y el JSON visibles. Después detén el servidor local con Ctrl+C. La prueba automatizada `php artisan test --compact tests/Feature/HealthTest.php` comprueba el mismo contrato.

## 2. Imagen y dependencias

`Dockerfile` usa `php:8.3-cli`, instala `dom`, `mbstring`, `pdo_sqlite` y `zip`, copia Composer desde la imagen oficial e instala paquetes de producción con `composer install --no-dev` a partir de `composer.lock`. La etapa final copia el código y `vendor/` generado en el build. Expone el puerto interno 8000 y arranca `php artisan serve --host=0.0.0.0 --port=8000` como servidor de laboratorio.

`.dockerignore` excluye `.env*`, `auth.json`, carpetas de credenciales, `vendor/`, bases locales y evidencias. Las variables se pasan al arrancar mediante `--env-file .env.docker`; el archivo real no se sube a Git ni se copia a la imagen.

## 3. Construcción y dos contenedores

Copia el ejemplo y genera la clave localmente. Pega la clave en `APP_KEY=` de `.env.docker`, sin mostrarla en capturas. Si ya existen los contenedores de una ejecución anterior, elimínalos antes de repetir los comandos `docker run` con `docker rm -f is803-api-uno is803-api-dos`.

```powershell
Copy-Item .env.docker.example .env.docker
php artisan key:generate --show
docker info
docker build -t is803-api:v1 .
docker images is803-api
docker run -d --name is803-api-uno -p 8001:8000 --env-file .env.docker -e APP_URL=http://localhost:8001 is803-api:v1
docker run -d --name is803-api-dos -p 8002:8000 --env-file .env.docker -e APP_URL=http://localhost:8002 is803-api:v1
docker ps
```

En Linux o macOS, cambia `Copy-Item` por `cp`. La primera construcción requiere acceso a imágenes y paquetes, o una caché Docker ya preparada. Captura en PowerShell el final correcto del build, `docker images is803-api` y `docker ps` mostrando los nombres y los mapeos de puertos.

## 4. Respuestas y prueba de aislamiento

Con ambos contenedores activos, abre en Postman **02 Contenedor uno puerto 8001** y pulsa **Send**. Captura `capturas/06-uno-antes-postman.png` con URL, estado **200 OK** y `{"status":"ok"}`. Repite con **03 Contenedor dos puerto 8002** y guarda `capturas/07-dos-antes-postman.png`.

Después ejecuta en PowerShell:

```powershell
docker stop is803-api-uno
docker ps -a --filter name=is803-api
```

Captura `capturas/08-estado-tras-detener.png`: `is803-api-uno` debe aparecer detenido y `is803-api-dos` en ejecución. En Postman vuelve a pulsar **Send** en **02 Contenedor uno puerto 8001**. La conexión debe fallar; captura `capturas/09-uno-despues-postman.png` mostrando la URL y el error de conexión. Luego pulsa **Send** en **03 Contenedor dos puerto 8002**. Debe conservar el estado **200 OK** y `{"status":"ok"}`; captura `capturas/10-dos-despues-postman.png`.

Los nombres, IDs de contenedor y puertos del anfitrión identifican cada instancia. Detener una no detiene la otra porque son procesos aislados con su propia red y ciclo de vida. Las dos usan la misma imagen, así que la diferencia observada no depende de versiones de código distintas.

El endpoint de salud no consulta SQLite. Esta prueba demuestra aislamiento de los procesos HTTP; no demuestra por sí sola aislamiento de datos ni persistencia. Se pueden retirar los contenedores de prueba con `docker rm is803-api-uno` y `docker stop is803-api-dos` seguido de `docker rm is803-api-dos`.

## Orden de las capturas

En Windows usa Win+Shift+S, pega el recorte en Paint con Ctrl+V y guárdalo con Ctrl+S. En Postman deja visibles la URL, el indicador de estado y **Body → Pretty → JSON**. Amplía el panel de respuesta si hace falta.

| N.º | Momento exacto | Captura requerida |
| --- | --- | --- |
| 01 | Tras **Send** en **01 Salud local**, antes de detener `php artisan serve` | Postman: URL local, **200 OK**, `{"status":"ok"}`. `01-health-local-postman.png` |
| 02 | Antes de construir | Editor: `Dockerfile` completo con comentarios, `EXPOSE` y `CMD`. `02-dockerfile.png` |
| 03 | Antes de construir | Editor: `.dockerignore` con `.env*` y exclusiones de credenciales. `03-dockerignore.png` |
| 04 | Al terminar `docker build` | PowerShell: comando y líneas finales de construcción correcta. `04-build.png` |
| 05 | Con ambos contenedores activos | PowerShell: `docker images is803-api` y `docker ps`, mostrando imagen, nombres y puertos. `05-dos-contenedores.png` |
| 06 | Antes de `docker stop`, tras **Send** en la petición 02 | Postman: URL 8001, **200 OK** y JSON. `06-uno-antes-postman.png` |
| 07 | Antes de `docker stop`, tras **Send** en la petición 03 | Postman: URL 8002, **200 OK** y JSON. `07-dos-antes-postman.png` |
| 08 | Justo después de `docker stop is803-api-uno` | PowerShell: `docker ps -a --filter name=is803-api`, uno detenido y otro activo. `08-estado-tras-detener.png` |
| 09 | Después de detener el primero, tras repetir **Send** en la petición 02 | Postman: URL 8001 y error de conexión. `09-uno-despues-postman.png` |
| 10 | Después de detener el primero, tras repetir **Send** en la petición 03 | Postman: URL 8002, **200 OK** y JSON. `10-dos-despues-postman.png` |

## Entrega

El PDF individual en `docs/Informe_Individual_Dos_Contenedores.pdf` contiene el Dockerfile comentado, los comandos y las respuestas reales comprobadas por terminal. La colección de Postman permite tomar capturas adicionales de las respuestas HTTP sin cambiar la prueba. Guarda en `capturas/` las imágenes de Postman y de los comandos Docker. No adjuntes `.env.docker`, claves, bases SQLite ni `vendor/`.
