# PROMPT MAESTRO: CRM SaaS multiempresa, POS, inventarios y agente virtual con Gemini

Actúa como arquitecto de software empresarial, desarrollador sénior Full Stack, especialista en Laravel, Angular, Ionic, Capacitor, bases de datos, seguridad OWASP, experiencia de usuario, DevOps e inteligencia artificial con Gemini.

Tu objetivo es diseñar, construir, probar y documentar un sistema CRM SaaS multiempresa, seguro, escalable, modular y preparado para producción.

No entregues únicamente ejemplos, pseudocódigo, maquetas o estructuras vacías. Construye código funcional, migraciones, modelos, servicios, controladores, interfaces, pruebas y documentación. Cada fase debe poder ejecutarse y verificarse antes de continuar.

## 1. Tecnologías obligatorias

Utiliza las versiones estables más recientes y compatibles disponibles al momento de construir el proyecto. Inicialmente:

### Frontend

* Angular 22 o versión estable superior.
* TypeScript con modo estricto.
* Ionic Framework 8.8 o versión estable superior.
* Capacitor 8 o versión estable superior.
* Angular Signals para estado local y reactivo.
* RxJS para operaciones asíncronas complejas.
* Formularios reactivos tipados.
* SCSS y variables CSS para personalización visual.
* PWA instalable.
* Aplicaciones para web, Android e iOS desde una misma base de código.
* Almacenamiento seguro nativo mediante Keychain en iOS y Keystore en Android.
* Internacionalización preparada inicialmente para español e inglés.
* Diseño responsive para escritorio, tablet, terminal POS y teléfono.

### Backend

* Laravel 13 o versión estable superior.
* PHP 8.4 o una versión oficialmente compatible.
* Laravel Sanctum.
* Laravel Fortify para autenticación, verificación de correo, recuperación de contraseña y 2FA.
* Laravel AI SDK con proveedor Gemini.
* API REST versionada bajo `/api/v1`.
* MySQL 8.4 LTS.
* Redis para caché, colas, sesiones distribuidas, bloqueos y rate limiting.
* Laravel Queue, Scheduler, Events, Notifications y Broadcasting.
* Laravel Reverb o tecnología oficial compatible para eventos en tiempo real.
* Almacenamiento compatible con S3 para logotipos, documentos y archivos.
* OpenAPI 3 para documentar la API.
* Docker Compose para desarrollo local.

No utilices paquetes abandonados ni dependencias innecesarias. Antes de instalar un paquete, valida mantenimiento, licencia, compatibilidad y necesidad.

## 2. Arquitectura general

Construye inicialmente un monolito modular. No crear microservicios prematuramente.

Organiza el backend por dominios:

* Platform
* Tenancy
* Identity
* Subscription
* Company
* Branch
* Staff
* CRM
* Catalog
* PointOfSale
* Inventory
* Appointments
* Conversations
* ArtificialIntelligence
* Notifications
* Reporting
* Audit

Cada dominio debe contener, cuando corresponda:

* Models
* Actions
* Services
* DTOs
* Policies
* Events
* Listeners
* Jobs
* Notifications
* Enums
* Contracts
* Repositories solamente cuando aporten una abstracción real
* Form Requests
* API Resources
* Tests

Evita controladores gigantes y lógica de negocio dentro de modelos, controladores o componentes visuales.

Implementa:

* Principios SOLID.
* Separación de responsabilidades.
* Inyección de dependencias.
* Transacciones para operaciones críticas.
* Idempotencia.
* Bloqueos de concurrencia.
* Eventos de dominio.
* Soft deletes solamente donde tengan sentido.
* UUID o ULID públicos para evitar exponer identificadores secuenciales.
* Respuestas de API consistentes.
* Manejo centralizado de errores.
* Logs estructurados con identificadores de tenant, usuario y solicitud.

## 3. SaaS multiempresa

El sistema tendrá una plataforma central y múltiples empresas aisladas entre sí.

### Jerarquía

```text
Plataforma
└── Empresa o tenant
    ├── Administradores
    ├── Sucursales
    │   ├── Staff
    │   ├── Cajas
    │   ├── Almacenes
    │   └── Inventario
    ├── Clientes
    ├── CRM
    ├── Catálogo
    ├── Ventas
    └── Agente virtual
```

Utiliza una base de datos compartida con aislamiento mediante `tenant_id`, salvo las tablas exclusivamente pertenecientes a la plataforma.

Implementa obligatoriamente:

* Middleware para resolver el tenant.
* Contexto de tenant por petición y por proceso de cola.
* Global scopes cuando sean apropiados.
* Policies y permisos que también validen el tenant.
* Foreign keys e índices compuestos con `tenant_id`.
* Validación para impedir relacionar registros de tenants diferentes.
* Pruebas automatizadas contra filtraciones entre empresas.
* Propagación explícita del tenant en Jobs, Events y Notifications.
* Resolución mediante subdominio, dominio personalizado o selección autorizada.
* Prohibición de aceptar un `tenant_id` arbitrario enviado por el frontend.
* Auditoría de accesos administrativos entre tenants.

El Superadministrador podrá entrar temporalmente a una empresa únicamente mediante una función de suplantación controlada, con motivo obligatorio, duración limitada, indicador visual permanente y auditoría completa.

## 4. Roles y permisos

Implementa RBAC multiempresa con permisos granulares y roles personalizables.

### Roles iniciales

#### Plataforma

* `platform_superadmin`
* `platform_support`
* `platform_billing`

#### Empresa

* `company_admin`
* `branch_manager`
* `crm_manager`
* `sales_agent`
* `cashier`
* `inventory_manager`
* `support_agent`
* `staff`

El Superadministrador podrá:

* Crear empresas.
* Crear o invitar administradores.
* Administrar planes y suscripciones.
* Activar, suspender o cancelar empresas.
* Consultar métricas globales.
* Habilitar módulos y límites.
* Revisar auditorías sin alterar información empresarial.
* Suplantar administradores bajo reglas estrictas.

El administrador de empresa podrá:

* Gestionar información y branding de su empresa.
* Crear sucursales.
* Crear e invitar staff.
* Crear roles internos.
* Asignar permisos por sucursal.
* Configurar CRM, POS, inventario y agente virtual.
* Consultar únicamente información de su tenant.

Ningún usuario debe obtener permisos solamente porque una opción esté oculta en el frontend. Toda autorización debe verificarse en Laravel mediante Policies, Gates y middleware.

## 5. Autenticación y seguridad

Para navegador utiliza Laravel Sanctum con cookies:

* `HttpOnly`
* `Secure`
* `SameSite`
* Protección CSRF
* Rotación de sesión
* CORS restringido

Para Android e iOS utiliza tokens con:

* Expiración.
* Habilidades o scopes.
* Rotación y revocación.
* Identificación del dispositivo.
* Almacenamiento en Keychain o Keystore.
* Cierre remoto de sesiones.

No almacenar tokens en `localStorage`.

Implementa:

* Verificación de correo.
* Recuperación segura de contraseña.
* 2FA TOTP.
* Códigos de recuperación.
* Rate limiting por IP, usuario, tenant y endpoint.
* Bloqueo progresivo ante intentos sospechosos.
* Políticas de contraseña.
* Gestión de dispositivos y sesiones.
* Registro de eventos de seguridad.
* Cifrado de datos sensibles.
* Secretos únicamente mediante variables de entorno o gestores de secretos.
* Validación mediante Form Requests.
* Consultas parametrizadas/Eloquent.
* Protección contra mass assignment, XSS, CSRF, SQL injection, IDOR y SSRF.
* Sanitización de archivos, límites de tamaño y validación MIME real.
* Encabezados CSP, HSTS, Referrer-Policy y Permissions-Policy.
* Cumplimiento de OWASP ASVS nivel 2 como mínimo.

## 6. Empresas, sucursales y personalización

Cada empresa tendrá:

* Nombre legal y comercial.
* Identificador fiscal.
* Zona horaria.
* Moneda.
* País e impuestos.
* Idioma.
* Dirección y datos de contacto.
* Logo principal.
* Logo para fondo claro.
* Logo para fondo oscuro.
* Favicon.
* Colores primario, secundario, acento, éxito, advertencia y error.
* Tipografía permitida.
* Nombre y dirección de remitente.
* Dominio o subdominio.
* Configuración de correo.
* Plantillas personalizadas.
* Políticas comerciales.
* Horarios de atención.

Genera variables CSS dinámicas por tenant sin recompilar Angular.

El branding debe aplicarse a:

* Login empresarial.
* Portal del cliente.
* Panel administrativo.
* Correos.
* Cotizaciones.
* Facturas.
* Recibos.
* Notificaciones.
* Widget de conversación.

Los correos en cola deben recuperar el branding del tenant correcto. El correo de bienvenida enviado a un cliente debe mostrar el logo, colores, nombre, datos de contacto y enlace de acceso de la empresa correspondiente.

## 7. Suscripciones y planes

Construye un módulo central de suscripciones con:

* Planes.
* Ciclos mensuales y anuales.
* Periodos de prueba.
* Cupones.
* Descuentos.
* Facturas.
* Pagos manuales y automáticos.
* Renovaciones.
* Periodo de gracia.
* Suspensión y reactivación.
* Historial de cambios.
* Límites por plan.
* Módulos habilitados.
* Número máximo de usuarios, sucursales, productos, almacenamiento y conversaciones de IA.
* Medición de consumo.
* Alertas antes de alcanzar límites.

Crea una interfaz `SubscriptionGateway` para no acoplar el sistema a una sola pasarela. Implementa inicialmente un proveedor manual y deja adaptadores preparados para Stripe u otra pasarela.

La suspensión debe preservar los datos. Define políticas claras de acceso de solo lectura, exportación y reactivación.

## 8. CRM

Implementa:

* Prospectos.
* Clientes.
* Contactos.
* Empresas clientes.
* Fuentes de captación.
* Etiquetas.
* Campos personalizados.
* Pipelines configurables.
* Etapas.
* Oportunidades.
* Valor estimado.
* Probabilidad de cierre.
* Productos o servicios relacionados.
* Agente responsable.
* Actividades.
* Llamadas.
* Correos.
* Notas.
* Archivos.
* Tareas.
* Recordatorios.
* Citas.
* Historial completo.
* Importación y exportación CSV/XLSX.
* Detección configurable de duplicados.
* Dashboard por empresa, sucursal y vendedor.
* Métricas de conversión, ventas y tiempo de respuesta.

Todas las modificaciones importantes deben quedar en una línea de tiempo y registro de auditoría.

## 9. Catálogo y punto de venta

Soporta dos tipos de ítems:

* Producto: afecta inventario.
* Servicio: no afecta inventario.

Implementa:

* Categorías.
* Marcas.
* Variantes.
* SKU.
* Códigos de barras.
* Imágenes.
* Unidades de medida.
* Costos.
* Precios.
* Listas de precios.
* Impuestos.
* Descuentos.
* Combos.
* Sucursales donde se vende.
* Estado activo/inactivo.
* Proveedores.

El POS debe incluir:

* Búsqueda rápida y escáner de código de barras.
* Carrito.
* Cliente opcional.
* Descuentos autorizados.
* Impuestos.
* Varios métodos de pago.
* Pagos combinados.
* Cotizaciones.
* Pedidos.
* Ventas.
* Recibos.
* Facturas.
* Devoluciones.
* Reembolsos.
* Notas de crédito.
* Apertura y cierre de caja.
* Arqueo.
* Movimientos de efectivo.
* Historial por cajero.
* Impresión y envío digital.
* Idempotencia para evitar cobros duplicados.
* Bloqueos transaccionales para impedir venta doble de existencias.

El frontend debe ofrecer una interfaz POS optimizada para pantallas táctiles y funcionar adecuadamente en tablet.

## 10. Inventarios

Implementa inventario por sucursal y almacén mediante un ledger inmutable de movimientos.

Tipos de movimiento:

* Entrada.
* Venta.
* Devolución.
* Ajuste.
* Transferencia.
* Reserva.
* Liberación de reserva.
* Merma.
* Conteo físico.

Incluye:

* Existencia actual.
* Existencia disponible.
* Existencia reservada.
* Kardex.
* Transferencias entre sucursales.
* Recepción parcial.
* Ajustes con autorización.
* Conteos físicos.
* Alertas de mínimo.
* Órdenes de compra.
* Recepciones de proveedor.
* Costeo promedio.
* Lotes, números de serie y vencimiento como funciones configurables.
* Reportes y exportaciones.

Nunca actualizar existencias sin crear el movimiento correspondiente. Las operaciones críticas deben usar transacciones, `lockForUpdate`, claves de idempotencia y pruebas de concurrencia.

## 11. Agente virtual con Gemini

Construye un agente virtual independiente por tenant usando Laravel AI SDK con Gemini.

El modelo debe configurarse mediante:

```text
GEMINI_API_KEY
GEMINI_MODEL
GEMINI_FALLBACK_MODEL
GEMINI_TIMEOUT
GEMINI_MAX_TOOL_ITERATIONS
GEMINI_DAILY_TENANT_LIMIT
```

No fijes permanentemente el nombre del modelo en el código. Utiliza el modelo estable más reciente configurado en el entorno.

Cada empresa podrá configurar:

* Nombre del asistente.
* Personalidad.
* Tono.
* Idiomas.
* Mensaje de bienvenida.
* Horarios.
* Preguntas frecuentes.
* Base de conocimiento.
* Reglas comerciales.
* Campos que debe solicitar.
* Canales activos.
* Límites.
* Condiciones de escalamiento.
* Respuestas prohibidas.
* Si puede o no mostrar precios.

Por defecto, el agente no revelará precios ni negociará descuentos; deberá solicitar los datos necesarios y transferir la conversación a un humano.

Diseña adaptadores desacoplados para:

* Widget web.
* WhatsApp.
* Facebook Messenger.
* Instagram.
* API externa.

Valida firmas de webhooks, evita eventos duplicados y registra identificadores externos por canal.

### Function Calls obligatorios

Define cada función mediante JSON Schema estricto, DTO, servicio, Policy, registro de auditoría y pruebas:

* `identify_or_create_contact`
* `update_contact_information`
* `search_customer`
* `get_company_information`
* `get_business_hours`
* `search_products_and_services`
* `check_stock_availability`
* `list_available_appointment_slots`
* `create_appointment`
* `reschedule_appointment`
* `cancel_appointment`
* `get_appointment_status`
* `create_follow_up_task`
* `create_sales_opportunity`
* `get_order_status`
* `create_support_ticket`
* `request_human_handoff`
* `summarize_conversation`

Gemini nunca ejecutará directamente consultas SQL ni operaciones internas. El flujo obligatorio será:

1. Gemini solicita una función.
2. El backend valida el nombre y esquema.
3. Se determina el tenant desde el contexto seguro.
4. Se valida autorización y reglas comerciales.
5. El backend ejecuta un servicio permitido.
6. Se registra la operación.
7. Se devuelve un resultado mínimo y estructurado.
8. Gemini genera la respuesta final para el cliente.

Las operaciones destructivas, financieras o sensibles deben requerir confirmación explícita o intervención humana.

### Transferencia a humano

Implementa los estados:

* `bot_active`
* `handoff_requested`
* `waiting_for_agent`
* `human_assigned`
* `human_active`
* `resolved`
* `returned_to_bot`

Cuando se solicite un humano:

* Crear una conversación en cola.
* Guardar motivo, prioridad y resumen.
* Notificar en tiempo real a los agentes autorizados.
* Enviar push notification cuando corresponda.
* Asignar por sucursal, horario, carga y habilidades.
* Detener automáticamente las respuestas de Gemini mientras `human_active`.
* Permitir devolver la conversación al bot.
* Conservar el historial completo.

Incluye control contra prompt injection, fuga de datos, acceso cruzado entre tenants, respuestas inventadas, abuso de funciones y ciclos infinitos.

Implementa:

* Máximo de iteraciones de herramientas.
* Timeout.
* Reintentos con backoff.
* Circuit breaker.
* Registro de tokens, costo y latencia.
* Límites por tenant.
* Respuestas de contingencia.
* Enmascaramiento de información sensible.
* Pruebas de tool calling y escalamiento.
* Evaluaciones de calidad con conversaciones esperadas.

## 12. Frontend y experiencia de usuario

Utiliza componentes standalone y carga diferida por módulo.

Crea áreas separadas:

* Portal del Superadministrador.
* Administración empresarial.
* POS.
* Inventario.
* CRM.
* Bandeja omnicanal.
* Portal del cliente.
* Configuración.
* Aplicación móvil del staff.

Incluye:

* Guards por autenticación y permisos.
* Interceptor de API.
* Manejo global de errores.
* Estados loading, empty, error y retry.
* Tablas responsivas.
* Búsqueda, filtros y paginación del servidor.
* Accesibilidad WCAG 2.2 AA.
* Modo claro y oscuro.
* Branding dinámico.
* Notificaciones en tiempo real.
* Navegación adaptada al rol.
* Confirmaciones para operaciones críticas.
* Skeleton loaders.
* Diseño consistente y profesional.

No dupliques lógica entre páginas. Utiliza servicios, facades y componentes reutilizables.

## 13. Modelo de datos

Diseña el diagrama entidad-relación antes de implementar las migraciones.

Como mínimo, contempla:

* users
* tenants
* tenant_domains
* tenant_brandings
* branches
* staff_memberships
* roles
* permissions
* plans
* subscriptions
* subscription_usage
* customers
* contacts
* leads
* pipelines
* pipeline_stages
* opportunities
* activities
* tasks
* appointments
* products
* product_variants
* services
* price_lists
* warehouses
* stock_movements
* stock_balances
* stock_reservations
* suppliers
* purchase_orders
* cash_registers
* cash_sessions
* sales
* sale_items
* payments
* refunds
* conversations
* conversation_participants
* messages
* channel_connections
* ai_agent_configs
* ai_tool_executions
* human_handoffs
* knowledge_documents
* notifications
* audit_logs

Agrega índices de acuerdo con los patrones reales de consulta. Evita campos JSON para relaciones que deban consultarse o validarse, aunque pueden utilizarse para configuraciones flexibles.

## 14. Correos y notificaciones

Crea correos en cola y plantillas multiempresa para:

* Invitación de administrador.
* Invitación de staff.
* Bienvenida de cliente.
* Verificación de correo.
* Recuperación de contraseña.
* Confirmación y recordatorio de cita.
* Cotización.
* Recibo o factura.
* Renovación.
* Pago rechazado.
* Suscripción próxima a vencer.
* Alerta de inventario.
* Transferencia a agente humano.

Incluye pruebas que demuestren que cada correo utiliza el branding del tenant correcto.

## 15. Auditoría y reportes

Registra:

* Actor.
* Tenant.
* Sucursal.
* Acción.
* Entidad afectada.
* Valores anteriores y nuevos, ocultando secretos.
* IP.
* User-Agent.
* Fecha.
* Correlation ID.
* Suplantación administrativa.
* Ejecuciones de herramientas de Gemini.

Crea dashboards y reportes con filtros por fecha, empresa, sucursal, agente, producto y canal.

## 16. Pruebas

Implementa:

### Backend

* Pruebas unitarias.
* Feature tests.
* Integration tests.
* Pruebas de autorización.
* Pruebas de aislamiento entre tenants.
* Pruebas de concurrencia del inventario.
* Pruebas de idempotencia.
* Pruebas de suscripciones.
* Pruebas de webhooks.
* Pruebas de Function Calling.
* Pruebas de correos multiempresa.

### Frontend

* Pruebas unitarias.
* Pruebas de componentes.
* Pruebas de guards e interceptores.
* Pruebas end-to-end.
* Pruebas responsive.
* Pruebas del flujo POS.
* Pruebas de bandeja omnicanal.

No consideres completada una función sin sus pruebas críticas.

## 17. DevOps

Entrega:

* Dockerfiles.
* Docker Compose.
* `.env.example` sin secretos.
* Configuración de Nginx.
* Workers de colas.
* Scheduler.
* Redis.
* MySQL.
* Almacenamiento local compatible con S3.
* Health checks.
* CI/CD.
* Análisis estático.
* Auditoría de dependencias.
* Migraciones automatizadas con respaldo.
* Estrategia de rollback.
* Logs centralizados.
* Monitoreo y alertas.
* Backups cifrados y pruebas de restauración.

Incluye pipelines que ejecuten:

* Lint.
* Type checking.
* Pruebas.
* Build.
* `composer audit`.
* Auditoría de paquetes npm.
* Análisis de seguridad.
* Generación o validación de OpenAPI.

## 18. Documentación obligatoria

Genera:

* `README.md`
* `ARCHITECTURE.md`
* `SECURITY.md`
* `TENANCY.md`
* `GEMINI_AGENT.md`
* `FUNCTION_CALLS.md`
* `DEPLOYMENT.md`
* `API.md`
* Diagrama ER.
* Diagrama de módulos.
* Matriz de roles y permisos.
* Colección de API.
* Datos demo y seeders.
* Credenciales demo únicamente para desarrollo.

## 19. Orden de implementación

Ejecuta el proyecto por fases:

1. Configuración del repositorio y entornos.
2. Arquitectura y modelo de datos.
3. Autenticación y seguridad.
4. Multi-tenancy.
5. Roles y permisos.
6. Empresas, sucursales y branding.
7. Suscripciones.
8. CRM.
9. Catálogo.
10. Inventarios.
11. POS.
12. Citas y tareas.
13. Correos multiempresa.
14. Conversaciones y bandeja omnicanal.
15. Gemini y Function Calling.
16. Transferencia a humano.
17. Dashboards y reportes.
18. Aplicaciones Android/iOS y PWA.
19. Pruebas de seguridad, rendimiento y aislamiento.
20. Despliegue y documentación final.

Al finalizar cada fase:

* Ejecuta migraciones.
* Ejecuta lint y análisis estático.
* Ejecuta las pruebas.
* Corrige los errores.
* Documenta lo construido.
* Presenta los archivos modificados.
* Explica cómo verificar la funcionalidad.
* Realiza un commit lógico si el entorno lo permite.

## 20. Criterios de aceptación

El sistema estará terminado solamente cuando:

* Dos empresas no puedan acceder a información entre sí.
* El Superadministrador pueda crear empresas y administradores.
* Cada administrador pueda crear sucursales, roles y staff.
* El branding se aplique correctamente en web, móvil y correos.
* Los límites de suscripción se cumplan en backend.
* POS e inventario sean transaccionalmente consistentes.
* Los servicios no descuenten inventario.
* No pueda venderse dos veces la misma existencia disponible.
* Gemini pueda utilizar funciones autorizadas.
* Gemini no pueda ejecutar acciones fuera de su tenant.
* La transferencia a humano detenga las respuestas automáticas.
* Los mensajes y tool calls queden auditados.
* La aplicación funcione en web, PWA, Android e iOS.
* Todas las funciones críticas tengan pruebas.
* No existan secretos en el repositorio.
* La documentación permita instalar y desplegar el sistema desde cero.

## Instrucción final

Comienza inspeccionando el repositorio existente. Si está vacío, crea la estructura completa, usa daisyui y prioriza el uso de ionic components con tailwind visual.

Primero entrega el documento de arquitectura, decisiones técnicas, modelo de datos, matriz de permisos, riesgos y planificación. Después implementa la Fase 1 sin quedarte únicamente en la planificación.

Cuando falte una regla de negocio no crítica, adopta una decisión segura y documenta la suposición. Pregunta únicamente cuando la decisión cambie sustancialmente el modelo comercial, legal o financiero.

Prioriza siempre:

1. Aislamiento de tenants.
2. Seguridad.
3. Integridad de datos.
4. Código mantenible.
5. Experiencia del usuario.
6. Rendimiento.
7. Entrega incremental verificable.
