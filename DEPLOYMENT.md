# Desarrollo y despliegue

## Entorno nativo recomendado (Laragon)

1. Inicia MySQL 8.4, Redis y Mailpit en Laragon.
2. Crea la base `xpert_crm` con `utf8mb4`.
3. Copia `backend/.env.example` a `backend/.env` y ajusta credenciales locales.
4. Ejecuta `composer install`, `php artisan key:generate` y
   `php artisan migrate` dentro de `backend`.
5. Ejecuta `php artisan serve`, `php artisan queue:work` y, cuando se habilite
   broadcasting, `php artisan reverb:start` en terminales separadas.
6. Ejecuta `npm ci` y `npm start` dentro de `frontend`.

Para Nginx/Apache de Laragon, el document root del backend debe ser
`backend/public`; nunca el directorio `backend` completo. Angular se sirve con
su servidor durante desarrollo o desde `frontend/dist/frontend/browser` tras
el build.

## Producción

La topología final separará web, workers, scheduler y Reverb, usando MySQL 8.4,
Redis y S3 administrados. Antes del primer despliegue se exigirán TLS, secretos
administrados, `APP_DEBUG=false`, cookies seguras, backups restaurados en una
prueba, health checks y rollback verificado. Docker no es necesario para el
flujo local actual; la receta reproducible de producción se añadirá en la fase
DevOps cuando se definan proveedor y plataforma destino.

