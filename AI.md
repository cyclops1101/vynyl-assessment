# Product Catalogue - Technical Interview Project

## Project Overview
Building a simple product catalogue using Laravel Filament with Sail for containerization.

## Tech Stack
- Laravel with Sail (Docker container)
- Filament (Admin panel)
- Database: TBD (likely MySQL/PostgreSQL via Sail)

## Data Model

### Product Fields (from sample data)
- `id` - integer, primary key
- `title` - string, required
- `description` - text, required
- `category_id` - foreign key (string "automotive" converted to relationship)
- `price` - decimal(8,2), required
- `stock` - integer, required
- `brand` - string, required
- `sku` - string, unique, required
- `weight` - decimal(8,2), required
- `timestamps` (created_at, updated_at)

### Category Fields
- `id` - integer, primary key
- `name` - string, unique (e.g., "automotive")
- `slug` - string, unique (optional but recommended)
- `timestamps`

### Relationships
- **Products** ↔ **Categories**: Many-to-One
  - Each product belongs to one category
  - Each category can have many products

## Project Status
**Status**: Database & Models Complete → Next: Filament Resources

## Progress Tracking

### Setup Phase
- [x] Laravel project initialization
- [x] Sail installation and configuration
- [x] Sail running
- [x] Filament installation
- [x] Database configuration

### Database & Models
- [x] Create Categories migration
- [x] Create Products migration
- [x] Create Category model
- [x] Create Product model
- [x] Define relationships (Product belongsTo Category, Category hasMany Products)
- [x] Create CategoryFactory
- [x] Create ProductFactory
- [x] Database seeder working

### Filament Resources
- [ ] Create Category resource
- [ ] Create Product resource
- [ ] Configure category relationship in Product form
- [ ] Set up table columns and filters

### Testing & Refinement
- [ ] Test CRUD operations for Categories
- [ ] Test CRUD operations for Products
- [ ] Verify relationship functionality
- [ ] Final review

## Notes & Decisions
- Using Sail for containerized development environment
- Filament will provide the admin interface for managing products and categories
- Sample data shows category as string ("automotive") - needs Category table with relationship
- Meta field (createdAt/updatedAt) from JSON maps to Laravel's timestamps

## Advisory Notes

### Migration Considerations
1. **Categories Migration**: Simple table with name/slug
2. **Products Migration**:
   - Note the field is `title` not `name` in the sample data
   - `category_id` foreign key with constraint
   - `price` and `weight` as decimal(8,2)
   - `sku` should be unique
   - `stock` as unsigned integer

### Data Import Strategy
- You'll need to seed categories first (extract unique category values)
- Then import products with proper category_id mapping

---
**Last Updated**: 2025-12-31
