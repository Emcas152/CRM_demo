# Matriz inicial de roles y permisos

`own` limita al registro asignado; `branch` a sucursales autorizadas; `tenant`
a toda la empresa; `platform` opera fuera del contexto empresarial.

| Capacidad | Superadmin | Soporte | Billing | Company admin | Manager | CRM manager | Sales | Cashier | Inventory | Support | Staff |
|---|---:|---:|---:|---:|---:|---:|---:|---:|---:|---:|---:|
| Gestionar tenants | platform | read | - | - | - | - | - | - | - | - | - |
| Gestionar planes | platform | - | platform | - | - | - | - | - | - | - | - |
| Suplantar con motivo | platform | limited | - | - | - | - | - | - | - | - | - |
| Branding/sucursales | read | read | - | tenant | branch | - | - | - | - | - | - |
| Roles y staff | read | read | - | tenant | branch | - | - | - | - | - | - |
| CRM | read | audited | - | tenant | branch | tenant | own | customer | - | assigned | own |
| Catálogo | read | - | - | tenant | branch | read | read | read | tenant | read | read |
| POS/caja | read | - | - | tenant | branch | read | own | branch | read | - | - |
| Inventario | read | - | - | tenant | branch | read | read | read | tenant | - | - |
| Conversaciones | read | audited | - | tenant | branch | tenant | assigned | - | - | tenant | assigned |
| Auditoría | platform | audited | billing | tenant | branch | crm | own | own | inventory | own | own |

La matriz es semilla, no autorización implícita. Cada endpoint requiere permiso
granular, Policy, pertenencia al tenant y, cuando aplique, alcance de sucursal.

