# Product Catalogue - Laravel Filament

A simple product catalogue application built with Laravel Filament and Sail for containerized development. This application manages products and categories with a many-to-one relationship.

## Tech Stack

-   **Laravel** - PHP framework
-   **Laravel Sail** - Docker development environment
-   **Filament** - Admin panel and CRUD interface
-   **MySQL** - Database (via Sail)

## Prerequisites

-   Docker Desktop installed and running
-   Git
-   Composer (optional, Sail can run composer commands)

## Getting Started

### 1. Clone the Repository

```bash
git clone <repository-url>
cd vynyl-assessment
```

### 2. Install Dependencies

```bash
composer install
```

Or if you don't have Composer installed locally:

```bash
docker run --rm \
    -u "$(id -u):$(id -g)" \
    -v "$(pwd):/var/www/html" \
    -w /var/www/html \
    laravelsail/php83-composer:latest \
    composer install --ignore-platform-reqs
```

### 3. Set Up Environment

```bash
cp .env.example .env
```

### 4. Start Sail

```bash
./vendor/bin/sail up -d
```

Or create an alias for convenience:

```bash
alias sail='./vendor/bin/sail'
sail up -d
```

### 5. Generate Application Key

```bash
sail artisan key:generate
```

### 6. Run Migrations

```bash
sail artisan migrate
```

### 7. Seed the Database

```bash
sail artisan db:seed
```

This will create sample categories and products with realistic test data.

### 8. Create a Filament Admin User (Optional)

If dev auto-login is disabled, create an admin user:

```bash
sail artisan make:filament-user
```

Follow the prompts to enter your name, email, and password.

## Accessing the Application

### Admin Panel

Visit: `http://localhost/admin`

If dev auto-login is enabled, you'll be automatically logged in. Otherwise, use the credentials you created in step 8.

## Features

### Product Management

-   Create, read, update, and delete products
-   Fields: Title, Description, Price, Stock, Brand, SKU, Weight
-   Associate products with categories
-   Search by title, SKU, and description
-   Sortable columns for price and other fields
-   Pagination (10, 30, or 50 items per page)

### Category Management

-   Create, read, update, and delete categories
-   Manage products within categories via relation manager
-   Products are preserved when categories are deleted (category_id set to null)

### Table Features

-   Searchable fields: title, SKU, description
-   Toggleable columns: description, created_at, updated_at
-   Price displayed with currency formatting
-   Bulk delete actions

## Database Schema

### Categories Table

-   `id` - Primary key
-   `title` - Category title (unique)
-   `timestamps` - Created/updated timestamps

### Products Table

-   `id` - Primary key
-   `category_id` - Foreign key (nullable, references categories)
-   `title` - Product title
-   `description` - Product description
-   `price` - Decimal(8,2)
-   `stock` - Unsigned integer
-   `brand` - Brand name
-   `sku` - Stock keeping unit (unique)
-   `weight` - Decimal(8,2)
-   `timestamps` - Created/updated timestamps

## Development Commands

### Stop Sail

```bash
sail down
```

### Run Migrations

```bash
sail artisan migrate
```

### Rollback Migrations

```bash
sail artisan migrate:rollback
```

### Fresh Migration with Seed

```bash
sail artisan migrate:fresh --seed
```

### Clear Cache

```bash
sail artisan cache:clear
sail artisan config:clear
sail artisan view:clear
```

### Run Tests

```bash
sail artisan test
```

### Access MySQL

```bash
sail mysql
```

### View Logs

```bash
sail logs
```

## Project Structure

```
app/
├── Models/
│   ├── Category.php        # Category model with hasMany relationship
│   └── Product.php         # Product model with belongsTo relationship
├── Filament/
│   └── Resources/
│       ├── CategoryResource.php
│       └── ProductResource.php
database/
├── factories/
│   ├── CategoryFactory.php
│   └── ProductFactory.php
├── migrations/
│   ├── *_create_categories_table.php
│   └── *_create_products_table.php
└── seeders/
    └── DatabaseSeeder.php
```

## Troubleshooting

### Sail command not found

Make sure you're using the full path or create an alias:

```bash
alias sail='./vendor/bin/sail'
```

### Port already in use

If port 80 is already in use, update the `APP_PORT` in your `.env` file:

```
APP_PORT=8080
```

Then access the app at `http://localhost:8080`

### Permission issues

Make sure Docker has proper permissions. On Linux:

```bash
sudo chown -R $USER:$USER .
```

## License

This project is for technical interview assessment purposes.
