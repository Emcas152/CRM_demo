# Arquitectura del CRM SaaS

## Objetivo y alcance

El producto se construye como un monolito modular con una API Laravel 13 y un
cliente Angular 22 + Ionic 8. La primera entrega establece límites de dominio,
contratos de seguridad, entorno reproducible y una base evolutiva. Separar el
despliegue en microservicios queda pospuesto hasta que métricas reales lo
justifiquen.

## Decisiones técnicas

| Decisión | Elección | Motivo |
|---|---|---|
| Identidad pública | ULID | Ordenable, no expone secuencias y tiene soporte nativo |
| Multiempresa | Base compartida y `tenant_id` | Operación simple con aislamiento verificable |
| API | REST `/api/v1` | Contrato estable para web, móvil e integraciones |
| Autenticación web | Sanctum con cookie HttpOnly | CSRF y sesiones sin tokens en almacenamiento web |
| Autenticación móvil | Tokens por dispositivo | Revocación, abilities y trazabilidad independientes |
| Procesamiento asíncrono | Redis + colas | Contexto de tenant explícito, reintentos y escalado |
| Tiempo real | Reverb | Integración oficial con broadcasting de Laravel |
| Archivos | API S3 | Compatible con proveedores y MinIO local |
| Estado UI | Signals + RxJS | Signals para estado local; RxJS para flujos asíncronos |
| IA | Contrato de proveedor + Gemini | Evita acoplar reglas de negocio al modelo |

## Módulos

```mermaid
flowchart LR
  Client[Angular / Ionic / PWA] --> API[API v1]
  API --> Identity
  API --> Tenancy
  API --> CRM
  API --> Catalog[Catálogo]
  API --> POS
  API --> Inventory[Inventario]
  API --> Conversations[Conversaciones]
  Conversations --> AI[Agente IA]
  POS --> Inventory
  CRM --> Appointments[Citas y tareas]
  Identity --> Audit[Auditoría]
  Tenancy --> Subscription[Suscripciones]
  API --> MySQL[(MySQL 8.4)]
  API --> Redis[(Redis)]
  API --> S3[(S3 / MinIO)]
```

El backend agrupa código en `app/Domain/<Dominio>` y mantiene controladores
HTTP delgados en `app/Http`. Los módulos no consultan tablas de otro módulo
para ejecutar reglas: colaboran mediante Actions, contratos y eventos.

## Flujo de una petición tenant

1. Un correlation ID identifica la petición.
2. El resolver obtiene el tenant desde un dominio verificado o una selección
   previamente autorizada; nunca desde un `tenant_id` libre del payload.
3. El middleware coloca un `TenantContext` inmutable en el contenedor.
4. autenticación, estado de suscripción y Policies autorizan la acción.
5. Actions ejecutan reglas y transacciones; los modelos tenant aplican scope.
6. Jobs y eventos serializan el identificador del tenant y restauran el
   contexto antes de ejecutarse.
7. La respuesta usa el sobre API común y el evento queda auditado.

## Consistencia y concurrencia

- Ventas, pagos, reservas y movimientos usan transacciones y claves de
  idempotencia únicas por tenant.
- Inventario se deriva de un ledger inmutable. `stock_balances` es una
  proyección bloqueada con `lockForUpdate`, nunca la fuente histórica.
- Importes monetarios se guardan como enteros en la unidad menor y con código
  ISO 4217; no se usa punto flotante.
- Fechas se almacenan en UTC y se presentan en la zona horaria del tenant.
- Las integraciones conservan IDs externos únicos por tenant, canal y cuenta.

## Observabilidad

Logs JSON contienen correlation ID, tenant, usuario, sucursal y actor de
suplantación sin incluir secretos ni datos personales completos. Health checks
separan proceso, base de datos, Redis, almacenamiento y colas. Métricas cubren
latencia, errores, profundidad de cola, consumo por tenant y uso/costo de IA.

## Decisiones diferidas

Pasarela de pago, proveedor fiscal por país, canales sociales y reglas legales
de retención requieren decisiones comerciales. Se implementarán detrás de
interfaces sin asumir un proveedor ni validez fiscal universal.

