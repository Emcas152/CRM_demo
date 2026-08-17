# Modelo de datos

## Diagrama entidad-relación inicial

```mermaid
erDiagram
  USERS ||--o{ STAFF_MEMBERSHIPS : belongs
  TENANTS ||--o{ STAFF_MEMBERSHIPS : employs
  TENANTS ||--o{ TENANT_DOMAINS : owns
  TENANTS ||--|| TENANT_BRANDINGS : brands
  TENANTS ||--o{ BRANCHES : operates
  TENANTS ||--o{ SUBSCRIPTIONS : subscribes
  PLANS ||--o{ SUBSCRIPTIONS : defines
  TENANTS ||--o{ CUSTOMERS : owns
  CUSTOMERS ||--o{ CONTACTS : has
  TENANTS ||--o{ LEADS : owns
  PIPELINES ||--o{ PIPELINE_STAGES : contains
  PIPELINE_STAGES ||--o{ OPPORTUNITIES : tracks
  TENANTS ||--o{ PRODUCTS : owns
  PRODUCTS ||--o{ PRODUCT_VARIANTS : varies
  BRANCHES ||--o{ WAREHOUSES : contains
  WAREHOUSES ||--o{ STOCK_MOVEMENTS : records
  PRODUCT_VARIANTS ||--o{ STOCK_MOVEMENTS : affects
  CASH_REGISTERS ||--o{ CASH_SESSIONS : opens
  CASH_SESSIONS ||--o{ SALES : records
  SALES ||--o{ SALE_ITEMS : contains
  SALES ||--o{ PAYMENTS : settles
  TENANTS ||--o{ CONVERSATIONS : owns
  CONVERSATIONS ||--o{ MESSAGES : contains
  CONVERSATIONS ||--o{ HUMAN_HANDOFFS : escalates
  AI_AGENT_CONFIGS ||--o{ AI_TOOL_EXECUTIONS : audits
  TENANTS ||--o{ AUDIT_LOGS : records
```

Todas las entidades empresariales incluyen `tenant_id`, ULID público,
timestamps e índices acordes al acceso. Las FK compuestas o validaciones de
servicio impiden relaciones cruzadas. Unicidades funcionales se acotan al
tenant: por ejemplo `(tenant_id, sku)` y `(tenant_id, idempotency_key)`.

## Agregados y reglas

- Tenant: dominios, branding, sucursales, membresías y configuración.
- Suscripción: plan, periodo, estado, límites y medición append-only.
- CRM: cliente/contacto, lead, oportunidad, actividad, tarea y cita.
- Catálogo: productos inventariables y servicios no inventariables.
- Inventario: movimientos inmutables, reservas y balance proyectado.
- Venta: sesión de caja, líneas, pagos, reembolsos e idempotencia.
- Conversación: participantes, mensajes, canal, handoff y herramientas IA.
- Auditoría: actor, tenant, cambios redactados, red y correlation ID.

JSON se limita a branding, preferencias y snapshots que no representen
relaciones consultables. Datos sensibles se cifran por columna.

