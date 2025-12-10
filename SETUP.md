# Price Comparison Tool - Laravel Prototype

A web scraper price comparison tool built with Laravel, featuring background job processing for fetching prices from multiple e-commerce platforms.

## Project Structure

### Architecture Components

- **Frontend**: Vue.js 3 (CDN) based single-page interface (`resources/views/index.blade.php`)
- **Backend**: Laravel RESTful API (stateless)
- **Database**: SQLite (file-based)
- **Queue System**: Database-backed queue for background jobs
- **Job Processing**: `FetchPriceFromSite` job that simulates price scraping

### Key Files

```
app/
├── Models/
│   ├── Product.php           # Product model with relationships
│   ├── Price.php             # Price model (marketplace data)
│   └── SearchJob.php         # Search job tracking model
├── Http/Controllers/Api/
│   ├── ProductController.php # API endpoints for products
│   ├── PriceController.php   # API endpoints for prices
│   └── SearchJobController.php # Job status and progress tracking
└── Jobs/
    └── FetchPriceFromSite.php # Background job for price fetching

database/
├── migrations/
│   ├── create_products_table.php
│   ├── create_prices_table.php
│   └── create_search_jobs_table.php
└── database.sqlite           # SQLite database file

routes/
├── api.php                   # API routes (stateless)
└── web.php                   # Web routes (serves the SPA)

resources/
└── views/
    └── index.blade.php       # Vue.js interface
```

## Database Schema

### products table
- `id`: Primary key
- `name`: Product name
- `description`: Product description
- `search_url`: URL from the search
- `embedding`: JSON field for similarity search vectors
- `timestamps`: Created/updated timestamps

### prices table
- `id`: Primary key
- `product_id`: Foreign key to products
- `source`: Enum (amazon, ebay, facebook, temu)
- `price`: Decimal price
- `availability`: Product availability status
- `condition`: Product condition
- `product_url`: Link to the product on marketplace
- `timestamps`: Created/updated timestamps

### search_jobs table
- `id`: Primary key
- `product_id`: Foreign key to products
- `status`: Enum (pending, processing, completed, failed)
- `total_sites`: Total sites to search (4)
- `completed_sites`: Count of completed site checks
- `error_message`: Error details if failed
- `timestamps`: Created/updated timestamps

### jobs table (Laravel's queue table)
- Stores queued background jobs for processing

## API Endpoints

### Products
- `GET /api/products` - List all products with latest prices
- `POST /api/products` - Create product and queue price fetching
- `GET /api/products/{id}` - Get product with full price history
- `PUT /api/products/{id}` - Update product
- `DELETE /api/products/{id}` - Delete product

### Prices
- `GET /api/prices` - List all prices (can filter by product_id or source)
- `POST /api/prices` - Manually add a price record
- `GET /api/prices/{id}` - Get specific price record
- `PUT /api/prices/{id}` - Update price record
- `DELETE /api/prices/{id}` - Delete price record

### Search Jobs
- `GET /api/search-jobs` - List all search jobs
- `GET /api/search-jobs/{id}` - Get specific search job with product data
- `GET /api/search-jobs/{id}/progress` - Get progress percentage

### Health
- `GET /api/health` - Health check endpoint

## Running the Application

### Prerequisites
- PHP 8.2+
- Composer
- SQLite3

### Setup

```bash
cd /home/gldanoob/dev/asm

# Install dependencies
composer install

# Database setup (already migrated)
php artisan migrate --force

# Optional: Seed with test data
php artisan db:seed
```

### Starting the Services

#### Terminal 1 - Web Server
```bash
cd /home/gldanoob/dev/asm
php artisan serve
```
Access the interface at: `http://localhost:8000`

#### Terminal 2 - Queue Worker
```bash
cd /home/gldanoob/dev/asm
php artisan queue:work --daemon
```

The queue worker processes background jobs to fetch prices from marketplaces.

## How It Works

1. **User enters product name** in the web interface
2. **API creates a Product record** and queues 4 background jobs (one per marketplace)
3. **SearchJob is created** to track progress
4. **Background worker processes jobs** asynchronously:
   - Each job simulates fetching price data from a marketplace
   - Price records are created in the database
   - SearchJob progress is updated
5. **Frontend polls for progress** and updates UI in real-time
6. **Once complete**, user sees price comparison across all platforms

## Architecture Decisions

### Stateless API Design
- All business logic is in controllers
- No session state required for API
- Each request is independent
- Perfect for distributed systems

### Database Queue
- Uses SQLite's built-in job queue table
- No external dependencies (Redis, RabbitMQ)
- Suitable for prototyping
- Easy to scale to Redis/Beanstalk

### Simulated Price Fetching
- `FetchPriceFromSite` job simulates marketplace APIs
- In production, would use:
  - Web scraping libraries (Goutte, etc.)
  - Official marketplace APIs
  - Gemini API for content extraction

### Vue.js Frontend
- No build step required (CDN)
- Real-time updates via polling
- Responsive design
- Can easily upgrade to full build pipeline

## Testing the Application

### Via Web UI
1. Navigate to `http://localhost:8000`
2. Enter a product name (e.g., "iPhone 15")
3. Watch as prices are fetched from 4 platforms
4. Refresh to see all previous searches

### Via API (curl examples)

```bash
# Create a product and queue jobs
curl -X POST http://localhost:8000/api/products \
  -H "Content-Type: application/json" \
  -d '{"name":"Laptop"}'

# Get all products
curl http://localhost:8000/api/products

# Get product with full details
curl http://localhost:8000/api/products/1

# Check job progress
curl http://localhost:8000/api/search-jobs/1/progress

# Get all prices
curl http://localhost:8000/api/prices

# Filter prices by source
curl "http://localhost:8000/api/prices?source=amazon"
```

## Key Technologies

- **Laravel 12**: Modern PHP framework
- **SQLite**: File-based SQL database
- **Vue.js 3**: Frontend framework
- **Axios**: HTTP client for API calls
- **Database Queue**: Built-in Laravel queue system

## Next Steps (Future Enhancements)

1. **Real web scraping**:
   - Integrate with Goutte for HTML scraping
   - Call official marketplace APIs
   - Use Gemini API for content extraction

2. **Web push notifications**:
   - Notify users when search completes
   - Real-time updates via WebSockets

3. **Price graphing**:
   - Show price trends over time
   - Chart.js or similar visualization

4. **Advanced features**:
   - User accounts and authentication
   - Saved searches and alerts
   - Price drop notifications
   - Similarity search using embeddings

## Notes

- The application uses database-backed queuing for simplicity
- Price fetching is simulated with random values
- Jobs process one at a time by default
- For production, consider using Redis for queuing
