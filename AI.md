# Product Catalogue - Technical Interview Project

## Project Overview
Building a simple product catalogue using Laravel Filament with Sail for containerization.

## Tech Stack
- Laravel with Sail (Docker container)
- Filament (Admin panel)
- Database: TBD (likely MySQL/PostgreSQL via Sail)

## Data Model
### Relationships
- **Products** ↔ **Categories**: Many-to-One
  - Each product belongs to one category
  - Each category can have many products

## Project Status
**Status**: Initial Setup

## Progress Tracking

### Setup Phase
- [ ] Laravel project initialization
- [ ] Sail installation and configuration
- [ ] Filament installation
- [ ] Database configuration

### Database & Models
- [ ] Create Categories migration
- [ ] Create Products migration
- [ ] Create Category model
- [ ] Create Product model
- [ ] Define relationships (Product belongsTo Category, Category hasMany Products)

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

## Questions to Consider
1. What fields will the Product model have? (e.g., name, description, price, SKU, stock)
2. What fields will the Category model have? (e.g., name, description, slug)
3. Any specific validation requirements?
4. Need for soft deletes on either model?
5. Any additional features needed? (images, variants, etc.)

---
**Last Updated**: 2025-12-31
