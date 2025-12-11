## Price Comparison Tool (Laravel + SQLite + Queue)

Background job–driven price comparison prototype. Users submit a product; four background jobs simulate fetching prices from Amazon, eBay, Facebook Marketplace, and Temu. Results are stored in SQLite and exposed via a stateless REST API with a simple Vue (CDN) UI.

### Prerequisites
- PHP 8.2+ with pdo_sqlite enabled
- Composer
- Node not required (Vue is loaded via CDN)

### Quick start
```bash
git clone <repo>
cd asm
composer install
cp .env.example .env
php artisan key:generate
touch database/database.sqlite
php artisan migrate --force
```

### Run the app
Terminal 1 (web):
```bash
php artisan serve --host=0.0.0.0 --port=8000
```

Terminal 2 (queue worker):
```bash
php artisan queue:work
```

Open http://localhost:8000 to use the UI.

### API endpoints (stateless)
- `POST /api/products` – body: `{ "name": "iPhone 15", "search_url": "optional" }`; queues 4 jobs
- `GET /api/products` – list products with latest prices and jobs
- `GET /api/products/{id}` – product with full price history
- `GET /api/prices` – list prices (filters: `product_id`, `source`)
- `GET /api/search-jobs/{id}/progress` – job progress snapshot
- `GET /api/health` – health check

Sample create + fetch:
```bash
curl -s -X POST http://localhost:8000/api/products \
	-H "Content-Type: application/json" \
	-d '{"name":"iPhone 15"}'

curl -s http://localhost:8000/api/products | jq
```

### How it works
1) POST `/api/products` creates `products` row and a `search_jobs` row (status `processing`, total_sites=4).
2) Four `FetchPriceFromSite` jobs enqueue (amazon, ebay, facebook, temu).
3) Worker runs the jobs, writes deterministic price rows to `prices`, updates `completed_sites`, marks job `completed` when done.
4) UI polls `/api/products` and shows prices/progress; `/api/search-jobs/{id}/progress` is available for explicit polling.

### Troubleshooting
- Prices not appearing: ensure the worker is running (`php artisan queue:work`).
- Database errors: confirm `database/database.sqlite` exists and `pdo_sqlite` is enabled.
- Seeing raw `{{ ... }}` in UI: hard-refresh after server restart to reload the fixed template.

### Tech stack
- Laravel 12, SQLite, database queue driver
- Vue 3 (CDN) + Axios (CDN)
