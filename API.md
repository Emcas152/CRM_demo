# API v1

Todas las respuestas exitosas propias usan `{ "data": ..., "meta": {} }` y
los errores `{ "error": { "code", "message", "details"? }, "meta": {} }`.
Cada respuesta incluye `X-Correlation-ID`.

## Estado

- `GET /api/v1/health`: estado básico del proceso.

## Identidad

- `POST /api/v1/auth/login` y `POST /api/v1/auth/logout`.
- `POST /api/v1/auth/forgot-password` y `POST /api/v1/auth/reset-password`.
- `POST /api/v1/auth/email/verification-notification`.
- `GET /api/v1/auth/email/verify/{id}/{hash}` con firma temporal.
- `POST /api/v1/auth/user/two-factor-authentication` y confirmación TOTP.
- Gestión de QR, secreto y códigos de recuperación bajo `user/two-factor-*`.
- Login, alta, confirmación y eliminación de passkeys bajo `passkeys` y
  `user/passkeys`.
- `POST /api/v1/auth/mobile/token`: emitir token de dispositivo.
- `POST /api/v1/auth/mobile/token/rotate`: rotar el token actual.
- `GET /api/v1/auth/devices`: listar dispositivos del usuario.
- `DELETE /api/v1/auth/devices/{publicId}`: revocar un dispositivo propio.

## Contexto empresarial

- `GET /api/v1/tenant/context`: devuelve el tenant activo después de
  autenticación, email verificado, resolución y membresía activa. Acepta el
  dominio verificado/subdominio o `X-Tenant`; ignora cualquier `tenant_id` del
  payload.

La lista exacta y middleware se consulta con:

```powershell
php artisan route:list --path=api/v1
```
