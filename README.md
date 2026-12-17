# Leasein Equipment

[![Laravel 13](https://img.shields.io/badge/Laravel-13-FF2D20?logo=laravel&logoColor=white)](https://laravel.com/)
[![PHP 8.4+](https://img.shields.io/badge/PHP-8.4%2B-777BB4?logo=php&logoColor=white)](https://www.php.net/)
[![Vue 3](https://img.shields.io/badge/Vue-3-42B883?logo=vuedotjs&logoColor=white)](https://vuejs.org/)
[![PrimeVue 4](https://img.shields.io/badge/PrimeVue-4-10B981?logo=primevue&logoColor=white)](https://primevue.org/)
[![PostgreSQL 17](https://img.shields.io/badge/PostgreSQL-17-4169E1?logo=postgresql&logoColor=white)](https://www.postgresql.org/)
[![Docker Compose](https://img.shields.io/badge/Docker-Compose-2496ED?logo=docker&logoColor=white)](https://docs.docker.com/compose/)

Browse rental equipment, filter the inventory by column, and paste codes from a spreadsheet to see which fragments match equipment in PostgreSQL. The sample data contains 12 equipment records.

## Run with Docker

You need Docker with the Compose v2 plugin. From the repository root, run the following in PowerShell:

```powershell
Copy-Item .env.example .env
docker compose up --build -d --wait
```

Open [http://localhost:8080](http://localhost:8080). Nginx serves the built Vue app and forwards `/api` to Laravel over the Compose network. Laravel runs migrations and seeds the demo on startup. PostgreSQL stores its data in a named volume.

Use `docker compose logs backend frontend` to inspect startup and request errors. Run `docker compose down` to stop the stack and keep the database volume.

## Run Laravel and Vue natively

Install PHP **8.4.1 or newer in the 8.x series**, Composer 2, and Node.js **22.18+ in the 22.x series or 24.12+** with npm. Enable PHP's `pdo_pgsql` extension for the database and `pdo_sqlite` for the API tests. Composer also needs the PHP `zip` extension, `unzip`, or 7-Zip to extract dependency archives.

The commands below use Docker for PostgreSQL. You can also use a local PostgreSQL instance with a database and credentials that match `backend/.env`.

If the full Docker stack is running, stop it first with `docker compose down`. From the repository root, start PostgreSQL:

```powershell
Copy-Item .env.example .env
docker compose up -d --wait postgres
```

In a terminal at the repository root, install and start Laravel:

```powershell
Set-Location backend
Copy-Item .env.example .env
composer install
php artisan key:generate
php artisan migrate --seed
php artisan serve --host=127.0.0.1 --port=8000
```

In a second terminal at the repository root, install and start Vue:

```powershell
Set-Location frontend
Copy-Item .env.example .env
npm.cmd ci
npm.cmd run dev -- --host 127.0.0.1 --port 5173 --strictPort
```

Open [http://127.0.0.1:5173](http://127.0.0.1:5173). Keep both terminals open. Vite forwards browser requests to `/api` to Laravel on port `8000`. Copy templates only when setting up a new environment. Keep your existing local values on subsequent runs. On macOS or Linux, use `cp`, `cd`, and `npm` for the corresponding commands.

## Environment variables

All three templates are committed. The local `.env` files are ignored. Values prefixed with `VITE_` can be exposed to the browser, so keep credentials in the backend or Compose environment.

| Template | Variables | Default local setup |
| --- | --- | --- |
| `.env.example` | `POSTGRES_DB`, `POSTGRES_USER`, `POSTGRES_PASSWORD`, `POSTGRES_PORT` | Compose initializes the database and maps container port `5432` to host port `5434`. |
| `backend/.env.example` | `APP_KEY`, `APP_URL`, `DB_CONNECTION`, `DB_HOST`, `DB_PORT`, `DB_DATABASE`, `DB_USERNAME`, `DB_PASSWORD` | Native Laravel uses `pgsql` at `127.0.0.1:5434`. Match its database settings to PostgreSQL and generate `APP_KEY` with Artisan. Compose supplies the container's database settings and generates its local key at startup. |
| `frontend/.env.example` | `VITE_API_BASE_URL`, `VITE_DEV_API_TARGET` | The browser uses `/api`. Native Vite proxies to `http://127.0.0.1:8000`. In Docker, Nginx handles `/api` for the built app. |

## API examples

Run these PowerShell commands with either setup. Use port `8080` for Docker or `5173` for native development.

```powershell
$base = 'http://localhost:8080'
Invoke-RestMethod "$base/api/equipos" -Headers @{ Accept = 'application/json' }

$body = @{ codigos = @('eq', 'EQ999') } | ConvertTo-Json
Invoke-RestMethod "$base/api/validar-equipos" -Method Post `
  -ContentType 'application/json' -Headers @{ Accept = 'application/json' } -Body $body
```

`GET /api/equipos` returns an array with `id`, `codigo`, `cliente`, `tipo`, `estado`, and `fecha_entrega` in `YYYY-MM-DD` format. The POST request above returns:

```json
{
  "encontrados": ["eq"],
  "no_encontrados": ["EQ999"]
}
```

The response classifies the submitted fragments in input order. Matches are literal, case-insensitive substrings. The API accepts up to 500 nonblank fragments with up to 100 characters each. Invalid requests return HTTP `422` with field errors when the client asks for JSON.

## Verification

From `backend/`, run `php artisan test`. This suite uses SQLite in memory. From `frontend/`, run `npm.cmd test` and `npm.cmd run build`.

Run this acceptance exercise in the browser with the PostgreSQL demo data:

1. Open the inventory. Confirm the page reports **12 equipment records** and the first page includes `EQ001`. In the Network panel, `GET /api/equipos` returns HTTP 200.
2. Go to page 2. Paste `eq` and `EQ999` on separate lines, then click **Filtrar por códigos pegados**. The table returns to page 1 and shows four matches. The alert lists `EQ999` as missing.
3. Enter `Andes` in the **Cliente** column filter. The table shows `EQ001` and `EQ-A18`.
4. Click **Limpiar** next to the paste form. The **Cliente** filter remains active and the table also shows `MN-312`. Clear the column filters to return to the full inventory.

## Deploy to Render

The root `render.yaml` defines a Vue static site, a Laravel Docker web service, and Render Postgres. Use the sample inventory for the public demo. Render's free API may take about a minute to wake after an idle period, and the free database expires after 30 days.

1. Publish `main` to GitHub after merging the release. In Render, choose **New → Blueprint**, connect this repository, and select `main`. The Blueprint uses `backend/Dockerfile.production` for the API and publishes `frontend/dist` for Vue.
2. From `backend/`, run `php artisan key:generate --show`. Enter the generated value in Render as the API's `APP_KEY`. Keep the same key across deployments. Render injects the private PostgreSQL connection as `DB_URL`. Startup runs migrations and inserts the demo seed without overwriting existing equipment.
3. Set the API's `CORS_ALLOWED_ORIGINS` to the public Vue origin, for example `https://leasein-equipment-web.onrender.com`, without a trailing slash. Set the static site's `VITE_API_BASE_URL` to the public Laravel URL ending in `/api`, for example `https://leasein-equipment-api.onrender.com/api`. Use the assigned URLs shown in the Render dashboard. If a hostname differs from the example, update the corresponding variable and redeploy. Vite reads its URL at build time.
4. Open `/up` on the public API and confirm it returns HTTP 200. Then open `/api/equipos` and confirm it returns 12 records. Open Vue in a private browser window and repeat the acceptance exercise above. If the API is asleep, wait for it to wake and retry.
5. Add the verified Vue and API URLs to this README after deployment. Share the public Vue URL and the GitHub repository with the reviewer.

Before pushing, include the three `.env.example` templates and both dependency lockfiles. Keep actual `.env` files, secrets, `vendor/`, `node_modules/`, and `.idea/` out of Git.

## Architecture and Development Conventions

The project applies **Domain-Driven Design (DDD)** in a modular monolith, with **Equipment** as the bounded context. Laravel organizes it under `backend/app/Modules/Equipment/`. Vue mirrors the same separation under `frontend/src/equipment/`.

| Layer | Laravel | Vue |
| --- | --- | --- |
| Domain | Equipment entity and code normalization | Equipment entity, pasted-line parsing, and literal matching |
| Application | List and validate use cases, plus the repository contract they consume | Pinia store coordinates loading, validation, and applied filters |
| Infrastructure | Eloquent adapts PostgreSQL to the repository contract | The HTTP adapter calls Laravel. The assembler maps JSON to domain objects |
| Presentation | HTTP controller, request validation, and JSON resource | Inventory view, PrimeVue table, and paste form |

Domain code stays independent of HTTP, the database, and the UI. PHP and JavaScript identifiers use English. The API keeps the Spanish field names required by the assignment, and the interface uses Spanish labels. PHPDoc and JSDoc describe data shapes and behavior at layer boundaries.
