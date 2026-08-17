# Seguridad

No publiques vulnerabilidades en issues. Repórtalas de forma privada a los
mantenedores de Xpert-developers y The Innovatio team, incluyendo versión,
impacto, pasos mínimos de reproducción y mitigación sugerida.

## Línea base

- OWASP ASVS nivel 2 como criterio mínimo.
- Autorización backend obligatoria; ocultar controles en UI no concede acceso.
- Ningún `tenant_id` del cliente determina el contexto de seguridad.
- Secretos solo en entorno; `.env` y credenciales reales no se versionan.
- Tokens web en cookies seguras HttpOnly; tokens móviles en Keychain/Keystore.
- Datos sensibles y logs se redactan; las acciones críticas se auditan.
- Dependencias se fijan mediante lockfiles y se auditan en CI.

Las políticas detalladas de tenancy, sesiones, archivos, CSP, rate limiting y
respuesta a incidentes se completan en las fases de identidad y multiempresa.

