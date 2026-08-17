# Multi-tenancy

El sistema usa una base compartida y aislamiento lógico mediante `tenant_id`.
La política base es deny-by-default: un modelo empresarial sin contexto no
devuelve filas y no permite crear registros.

## Resolución por petición

El middleware `tenant` resuelve en este orden:

1. dominio personalizado verificado en `tenant_domains`;
2. subdominio de `TENANCY_BASE_DOMAIN` asociado al slug;
3. header `X-Tenant` con ULID o slug, solamente para un usuario autenticado y
   con membresía activa.

Si dominio y header están presentes deben resolver el mismo tenant. Un
`tenant_id` en query string, body o parámetros del frontend nunca participa en
la resolución. Tenants suspendidos/cancelados y membresías no activas se
rechazan antes de ejecutar el controlador.

## Contexto y modelos

`TenantContext` es scoped, se inicializa una sola vez, no puede cambiar a otro
tenant y se limpia en `finally`. `TenantOwnedModel`:

- añade `TenantScope` a todas las consultas;
- agrega una condición imposible cuando falta contexto;
- asigna `tenant_id` desde el contexto al crear;
- rechaza intentos de sobrescribirlo;
- no incluye `tenant_id` entre campos mass-assignable.

Actualmente heredan esta base dominios, branding, sucursales y membresías. Los
modelos empresariales futuros deberán heredarla. Consultas sin scope se limitan
a infraestructura explícita como resolución de dominios, plataforma auditada y
verificación de membresía; no deben aparecer en controladores de negocio.

## Autorización

Resolver contexto no concede permisos. Cada acción pasa además por Policy y,
desde la Fase 5, permisos granulares RBAC. `BranchPolicy` ya exige que entidad,
contexto y membresía activa pertenezcan al mismo tenant.

## Colas y procesos largos

Todo Job empresarial implementa `TenantAwareJob`, serializa explícitamente el
ULID del tenant y declara `SetTenantContext` como middleware. Este restaura el
tenant y el contexto estructurado de logs durante la ejecución, y siempre los
limpia después. Events y Notifications deberán transportar el mismo ULID; no
se permite inferirlo desde estado global o desde un modelo posiblemente stale.

## Operaciones de plataforma

La futura suplantación no deshabilitará scopes globalmente. Usará un servicio
controlado con permiso de plataforma, motivo, TTL, banner permanente y audit
log. Soporte no obtiene acceso por conocer un ULID o dominio.

## Pruebas obligatorias para cada módulo

- sin contexto: cero resultados y creación rechazada;
- tenant A: no puede leer, actualizar, relacionar ni borrar datos de B;
- foreign keys compuestas impiden relaciones cruzadas directas;
- header requiere membresía y coincide con el dominio;
- jobs restauran y limpian contexto aun cuando fallen;
- Policies verifican tenant además del permiso funcional.

