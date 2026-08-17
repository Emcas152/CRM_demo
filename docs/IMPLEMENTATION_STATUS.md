# Roadmap verificable de implementación

Última revisión: 2026-08-16. Este documento refleja evidencia presente en el
repositorio; una casilla solo se marca cuando el código y sus pruebas están
versionados. Leyenda: `[x]` terminado, `[-]` en progreso, `[ ]` pendiente.

## Estado general

| Fase | Construido | Probado | Evidencia / salida pendiente |
|---|---:|---:|---|
| 1. Repositorio y entornos | [x] | [x] | Laravel/Angular, Laragon, CI, health y auditorías |
| 2. Arquitectura y modelo de datos | [x] | [x] | Núcleo ULID, relaciones, errores API y 9 pruebas backend |
| 3. Autenticación y seguridad | [x] | [x] | Fortify/Sanctum, passkeys, TOTP, dispositivos y 22 pruebas |
| 4. Multi-tenancy | [x] | [x] | Resolver, contexto, scopes, Policy, jobs y aislamiento probado |
| 5. Roles y permisos | [ ] | [ ] | Matriz diseñada; falta RBAC ejecutable |
| 6. Empresas, sucursales y branding | [ ] | [ ] | Branding UI base únicamente |
| 7. Suscripciones | [ ] | [ ] | Diseño inicial; falta gateway y enforcement |
| 8. CRM | [ ] | [ ] | Pendiente |
| 9. Catálogo | [ ] | [ ] | Pendiente |
| 10. Inventarios | [ ] | [ ] | Pendiente |
| 11. POS | [ ] | [ ] | Pendiente |
| 12. Citas y tareas | [ ] | [ ] | Pendiente |
| 13. Correos multiempresa | [ ] | [ ] | Mailpit configurado; plantillas pendientes |
| 14. Conversaciones y omnicanal | [ ] | [ ] | Pendiente |
| 15. Gemini y Function Calling | [ ] | [ ] | Variables preparadas; implementación pendiente |
| 16. Transferencia a humano | [ ] | [ ] | Pendiente |
| 17. Dashboards y reportes | [ ] | [ ] | Landing técnica, no dashboard funcional |
| 18. Android, iOS y PWA | [ ] | [ ] | Capacitor configurado; plataformas pendientes |
| 19. Seguridad, rendimiento y aislamiento | [ ] | [ ] | Controles incrementales; campaña final pendiente |
| 20. Despliegue y documentación final | [ ] | [ ] | CI y guía local iniciales; producción pendiente |

## Fase 1 — aceptación comprobada

- [x] Repositorio Git inicializado y remoto `origin` publicado.
- [x] Laravel 13 y API versionada bajo `/api/v1`.
- [x] Angular 22 estricto con componentes standalone y carga diferida.
- [x] Ionic 8.8, Capacitor 8.4.2, Tailwind y daisyUI.
- [x] Node 22.23.2 LTS compatible, flujo nativo con Laragon.
- [x] Correlation ID validado y devuelto por la API.
- [x] Endpoint de salud y sobre de respuesta consistente.
- [x] Build frontend, PHPUnit, Vitest, Pint y auditorías sin vulnerabilidades.
- [x] CI de GitHub para builds, pruebas, formato y auditorías.
- [x] Arquitectura, ER, permisos, riesgos, seguridad y despliegue inicial.
- [x] Licencia de Xpert-developers y The Innovatio team.

## Fase 2 — criterios de salida

- [x] Decisiones técnicas y límites de módulos documentados.
- [x] Diagrama ER conceptual documentado.
- [x] Identidades ULID y tablas núcleo de plataforma/tenant.
- [x] Foreign keys, unicidades e índices tenant-aware comprobados.
- [x] Modelos y relaciones núcleo tipados.
- [x] Migración completa desde cero y rollback comprobados en entorno de prueba.
- [x] Pruebas de integridad, unicidad y relación cruzada rechazada.
- [x] Diccionario de datos actualizado con el esquema ejecutable.

Resultado de cierre: 9 pruebas backend, 28 aserciones, Pint correcto y
`composer audit` sin vulnerabilidades. Frontend: build y prueba de branding
correctos, `npm audit` sin vulnerabilidades.

## Fase 3 — aceptación comprobada

- [x] Sesiones web stateful con Sanctum, CSRF y login/logout Fortify.
- [x] Registro público deshabilitado; futura alta por invitación autorizada.
- [x] Verificación de email y recuperación/cambio de contraseña.
- [x] Política fuerte de contraseña y rate limiting por email/IP.
- [x] TOTP confirmado y códigos de recuperación de un solo uso.
- [x] Passkeys WebAuthn oficiales con usuario ULID y cliente Angular.
- [x] Tokens móviles expirables con ability limitada y prefijo de seguridad.
- [x] Dispositivo, IP y User-Agent registrados; listado y revocación remota.
- [x] Rotación transaccional y reemplazo de token por instalación.
- [x] Encabezados CSP, nosniff, frame denial, Referrer y Permissions Policy.
- [x] Secretos y configuración documentados sin valores reales.

Resultado de cierre: 22 pruebas backend, 94 aserciones, migración limpia, Pint
correcto y auditorías Composer/npm sin vulnerabilidades. Build Angular y prueba
Vitest correctos. La ceremonia passkey real queda incluida en E2E sobre hardware
WebAuthn durante la Fase 18.

## Fase 4 — aceptación comprobada

- [x] Resolución por dominio personalizado verificado y subdominio.
- [x] Selección `X-Tenant` solo para usuario con membresía activa.
- [x] Conflicto rechazado cuando dominio y selección no coinciden.
- [x] `tenant_id` de query/body ignorado como fuente de contexto.
- [x] Contexto scoped, inmutable y limpiado después de petición/job.
- [x] Global scope deny-by-default cuando no existe contexto.
- [x] Asignación automática de tenant y rechazo de sobrescritura.
- [x] Policy inicial que verifica entidad, contexto y membresía.
- [x] Contrato y middleware para propagación explícita en colas.
- [x] Pruebas de filtración, FK cruzada, dominios, header y jobs.

Resultado de cierre: 32 pruebas backend, 121 aserciones, migración limpia, Pint
correcto y `composer audit` sin vulnerabilidades.

## Regla de actualización

Al cerrar cada fase se registran comandos ejecutados, número de pruebas,
resultado de auditorías, commit y limitaciones conocidas. Instalar una
dependencia o crear una maqueta no cuenta como funcionalidad terminada.

## Alcance aprobado para fidelización y venta asistida

- [ ] Clientes autenticados consultan historial de compras y puntos.
- [ ] Ledger de puntos de fidelidad con reglas por tenant y vencimiento opcional.
- [ ] Gemini puede preparar carrito con productos o servicios mediante tools autorizados.
- [ ] Crear una venta exige identidad, tenant seguro, confirmación explícita,
  idempotencia, Policy, cálculo backend y auditoría completa.
- [ ] Los productos descuentan inventario bajo bloqueo; los servicios nunca lo descuentan.
- [ ] Pagos, descuentos excepcionales y operaciones destructivas requieren un
  flujo financiero autorizado o intervención humana.

Estas tareas se implementan en Catálogo/POS/Fidelización y se exponen a Gemini
en la Fase 15; Gemini no calcula totales ni escribe ventas directamente.
