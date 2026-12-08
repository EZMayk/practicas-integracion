# Práctica 4.2: integración continua de la API Laravel

Trabajo individual de Maykel Josue Menendez Velez. El repositorio es [EZMayk/practicas-integracion](https://github.com/EZMayk/practicas-integracion). El flujo [CI Laravel](.github/workflows/ci.yml) se ejecuta con cada `push` y `pull_request`. En Ubuntu prepara PHP 8.3, instala las dependencias de Composer, crea un `.env` temporal desde `.env.example`, valida la sintaxis PHP y ejecuta las pruebas de Laravel. La clave generada dentro del runner no se publica en el repositorio.

## Secuencia demostrada

1. La prueba local inicial pasó con `php artisan test --compact`: 6 pruebas y 26 aserciones.
2. En el commit `d284583` se cambió solo la expectativa de `HealthTest` a `fallo-controlado`. La API siguió devolviendo `{"status":"ok"}`. La [ejecución fallida](https://github.com/EZMayk/practicas-integracion/actions/runs/47973912810) mostró 1 prueba fallida y 5 aprobadas; Composer y la validación sintáctica pasaron.
3. El siguiente commit devuelve la expectativa a `ok`. Su ejecución de GitHub Actions debe terminar en verde antes de presentar el informe final.

La prueba que falló fue `Tests\Feature\HealthTest::test_health_returns_ok_json_without_database_access` en `tests/Feature/HealthTest.php:15`. El fallo fue deliberado en la prueba, no en la ruta. La corrección restaura el contrato real de `GET /api/health`.

## Postman para la evidencia de la API

1. Inicia `php artisan serve --host=127.0.0.1 --port=8000` desde la raíz del proyecto.
2. En Postman importa `postman/HealthDosContenedores.postman_collection.json` si aún no está importada. Abre **01 Salud local** y pulsa **Send**.
3. Captura la URL, el estado **200 OK** y `{"status":"ok"}` en **Body → Pretty → JSON**. Guarda la captura en `capturas/health-postman-ci.png`.
4. Detén el servidor con Ctrl+C.

Postman comprueba la respuesta HTTP del proyecto local. El fallo y la corrección de CI se documentan con los enlaces y registros de GitHub Actions: Postman no ejecuta el workflow.

## Capturas de GitHub Actions

En GitHub abre **Actions → CI Laravel**. Toma una captura de la ejecución roja con el paso **Ejecutar pruebas** expandido y la línea que compara `fallo-controlado` con `ok`. Toma otra de la ejecución verde mostrando el job `verificar` y el resumen de pruebas. No captures ni compartas `.env`, claves o tokens. El informe PDF individual se guarda en `docs/`.
