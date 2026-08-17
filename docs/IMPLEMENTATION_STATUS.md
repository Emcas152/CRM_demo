# Roadmap verificable de implementación

Última revisión: 2026-08-16. Este documento refleja evidencia presente en el
repositorio; una casilla solo se marca cuando el código y sus pruebas están
versionados. Leyenda: `[x]` terminado, `[-]` en progreso, `[ ]` pendiente.

## Estado general

| Fase | Construido | Probado | Evidencia / salida pendiente |
|---|---:|---:|---|
| 1. Repositorio y entornos | [x] | [x] | Laravel/Angular, Laragon, CI, health y auditorías |
| 2. Arquitectura y modelo de datos | [x] | [x] | Núcleo ULID, relaciones, errores API y 9 pruebas backend |
| 3. Autenticación y seguridad | [ ] | [ ] | Sanctum/Fortify instalados, aún sin flujos |
| 4. Multi-tenancy | [ ] | [ ] | Requiere resolver, contexto, scopes y aislamiento |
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

## Regla de actualización

Al cerrar cada fase se registran comandos ejecutados, número de pruebas,
resultado de auditorías, commit y limitaciones conocidas. Instalar una
dependencia o crear una maqueta no cuenta como funcionalidad terminada.
