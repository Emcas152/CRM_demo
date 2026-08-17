# Riesgos y mitigaciones

| Riesgo | Impacto | Mitigación / criterio de salida |
|---|---|---|
| Fuga entre tenants | Crítico | Contexto seguro, scopes, Policies, FK/índices y pruebas negativas |
| Venta doble | Crítico | Ledger, transacción, bloqueo, reserva e idempotencia concurrente |
| Suplantación abusiva | Alto | Motivo, TTL, banner, permisos separados y auditoría inmutable |
| Prompt injection/tool abuse | Alto | Allowlist, JSON Schema, Policy, confirmación, límites y redacción |
| Webhook repetido o falso | Alto | Firma, timestamp, nonce e ID externo único |
| Suspensión destructiva | Alto | Solo lectura/exportación; datos preservados y reactivación auditable |
| Configuración fiscal incorrecta | Alto | Adaptadores por país y revisión legal antes de emitir documentos fiscales |
| Dependencia de Gemini | Medio | Contrato, timeout, circuit breaker, fallback y handoff humano |
| Costos sin control | Medio | Cuotas por tenant, alertas y medición de tokens/almacenamiento |
| Recuperación no probada | Alto | Backups cifrados y restauraciones automatizadas periódicas |

