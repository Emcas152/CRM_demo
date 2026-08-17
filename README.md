# CRM SaaS — Xpert-developers & The Innovatio team

Monorepo de un CRM SaaS multiempresa con POS, inventario y agente virtual. La
base actual corresponde a la Fase 1: arquitectura, Laravel 13, Angular 22,
Ionic 8, Capacitor 8, Tailwind/daisyUI y automatización de calidad.

## Requisitos locales

- PHP 8.3+ y Composer 2.8+
- Node 22.22.3+ (se recomienda 22 LTS) y npm 11+
- MySQL 8.4, Redis y Mailpit (incluidos en Laragon 2026)

## Inicio rápido con Laragon

```powershell
Copy-Item backend/.env.example backend/.env
Set-Location backend
composer install
php artisan key:generate
php artisan migrate
php artisan serve
```

En otra terminal:

```powershell
Set-Location frontend
npm ci
npm start
```

La API queda en `http://localhost:8000/api/v1`; Angular en
`http://localhost:4200`; Mailpit usa SMTP `127.0.0.1:1025` y su interfaz suele
estar expuesta por Laragon.

## Calidad

```powershell
cd backend; composer test; vendor/bin/pint --test; composer audit
cd ../frontend; npm test -- --watch=false; npm run build; npm audit
```

Consulta [ARCHITECTURE.md](ARCHITECTURE.md), [modelo de datos](docs/DATA_MODEL.md),
[permisos](docs/PERMISSIONS.md), [riesgos](docs/RISKS.md) y
[roadmap](docs/ROADMAP.md). El uso está sujeto a [LICENSE](LICENSE).

