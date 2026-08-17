# Autenticación y dispositivos

## Navegador

El navegador usa Fortify con el guard `web` y Sanctum stateful. Antes de
autenticar, Angular solicita `/sanctum/csrf-cookie`; la sesión permanece en una
cookie HttpOnly y el token CSRF se envía como `X-XSRF-TOKEN`. Nunca se guardan
credenciales o tokens en `localStorage`.

Rutas bajo `/api/v1/auth` incluyen login/logout, recuperación de contraseña,
verificación de correo, actualización de perfil/contraseña, TOTP, códigos de
recuperación y passkeys. El registro público está deshabilitado: las altas se
realizarán mediante invitación autorizada de plataforma o empresa.

La contraseña mínima tiene 12 caracteres, mayúsculas, minúsculas, número y
símbolo. Login aplica límites por email+IP; passkeys y TOTP tienen límites
independientes. Producción debe activar cookies `Secure`, TLS y HSTS.

## Passkeys

El usuario implementa el contrato oficial `PasskeyUser`; las credenciales
WebAuthn se asocian a usuarios ULID. Angular usa `@laravel/passkeys` y rutas
explícitas bajo `/api/v1/auth`. El dominio configurado en `APP_URL`, el relying
party ID y los orígenes permitidos deben coincidir exactamente en producción.

Passkeys permiten Windows Hello, Touch ID, Face ID o llaves FIDO2. El servidor
conserva la clave pública, nunca el secreto biométrico. Las operaciones de alta
y eliminación exigen sesión autenticada y confirmación reciente.

## Android/iOS

`POST /api/v1/auth/mobile/token` recibe email, contraseña, ID estable de la
instalación, nombre del dispositivo y, si está activo, TOTP o código de
recuperación. Devuelve el secreto una única vez. El cliente debe guardarlo en
Keychain/Keystore; esta integración nativa se completa en la Fase 18.

Los tokens:

- tienen ability `mobile` y vencimiento configurable (30 días por defecto);
- usan prefijo detectable por secret scanning;
- reemplazan el token anterior de la misma instalación;
- exponen ULID público, no el ID secuencial interno;
- registran dispositivo, última IP, User-Agent, uso y expiración;
- se pueden listar, rotar y revocar remotamente.

La rotación elimina el token anterior y crea el nuevo dentro de una transacción.
Los códigos de recuperación son de un solo uso.

## Variables

```text
SANCTUM_STATEFUL_DOMAINS
SANCTUM_MOBILE_EXPIRATION_DAYS
SANCTUM_TOKEN_PREFIX
PASSKEYS_USER_HANDLE_SECRET
PASSKEY_ALLOWED_ORIGINS
FRONTEND_URL
SESSION_DOMAIN
SESSION_SECURE_COOKIE
```

`PASSKEYS_USER_HANDLE_SECRET` debe ser un secreto estable en producción; si
cambia, puede afectar los identificadores opacos usados por WebAuthn.
