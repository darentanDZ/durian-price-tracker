# DurianHub 🌟 Durian Marketplace & Price Tracking Platform

DurianHub is a community-driven web platform that enables durian enthusiasts to discover stalls, track prices, and engage with fellow durian lovers. Similar to CoinMarketCap's approach to cryptocurrency pricing, DurianHub aggregates real-time durian variety prices from user contributions.

## 🎯 Project Status

**Current Phase:** Phase 1 MVP Foundation Complete

### Completed Features

- ✅ Laravel 12 project setup with authentication (Laravel Breeze)
- ✅ Tailwind CSS integration with custom DurianHub color scheme
- ✅ Database schema and migrations for core tables
- ✅ Eloquent models with relationships
- ✅ Seeder for popular durian varieties
- ✅ Controllers for stalls, prices, and dashboard
- ✅ Authorization policies for stalls
- ✅ Routes configuration
- ✅ Complete frontend views (home, stalls, prices)
- ✅ CoinMarketCap-style price dashboard with 24h/7d/30d changes
- ✅ Stall browsing with search and filters
- ✅ Price submission form with reputation rewards
- ✅ User registration with username field
- ✅ Responsive navigation with DurianHub branding
- ✅ Mobile-responsive layouts

### Next Steps (Phase 2)

- Add image upload functionality for stalls and price proofs
- Implement Leaflet.js map integration for stall locations
- Create review submission and display functionality
- Add Chart.js for price trend visualizations
- Build admin dashboard for content moderation

## 🚀 Technology Stack

### Backend
- **Framework:** Laravel 12.x
- **PHP Version:** 8.4
- **Database:** MySQL/PostgreSQL (SQLite for development)
- **Authentication:** Laravel Breeze

### Frontend
- **CSS:** Tailwind CSS 3.x with custom configuration
- **JavaScript:** Alpine.js (via Breeze)
- **Build Tool:** Vite
- **Future:** Chart.js for analytics, Leaflet.js for maps

### Key Packages
- `intervention/image-laravel` - Image processing
- `spatie/laravel-sluggable` - SEO-friendly URLs
- `@tailwindcss/forms` - Form styling

## 📋 Prerequisites

- PHP 8.2 or higher
- Composer
- Node.js & NPM
- MySQL, PostgreSQL, or SQLite

## 🛠️ Installation

### 1. Clone the Repository

```bash
git clone <repository-url>
cd durian-price-tracker
```

### 2. Install Dependencies

```bash
# Install PHP dependencies
composer install

# Install Node dependencies
npm install
```

### 3. Environment Setup

```bash
# Copy environment file
cp .env.example .env

# Generate application key
php artisan key:generate
```

### 4. Configure Database

Update your `.env` file with database credentials:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=durianhub
DB_USERNAME=your_username
DB_PASSWORD=your_password
```

For development, you can use SQLite:

```env
DB_CONNECTION=sqlite
# Comment out other DB_ variables
```

If using SQLite, create the database file:

```bash
touch database/database.sqlite
```

### 5. Run Migrations and Seeders

```bash
# Run migrations
php artisan migrate

# Seed durian varieties
php artisan db:seed --class=DurianVarietySeeder
```

### 6. Build Assets

```bash
# Development
npm run dev

# Production
npm run build
```

### 7. Start Development Server

```bash
php artisan serve
```

Visit `http://localhost:8000` in your browser.

## 📊 Database Schema

### Core Tables

#### Users
Extended with: `username`, `avatar`, `bio`, `location`, `reputation_score`, `is_verified`, `role`

#### Durian Varieties
`name`, `slug`, `chinese_name`, `description`, `characteristics`, `average_price`

#### Stalls
`name`, `slug`, `description`, `address`, `latitude`, `longitude`, `operating_hours` (JSON), `contact_phone`, `contact_social` (JSON), `amenities` (JSON), `images` (JSON), `is_verified`, `verification_count`, `status`, `user_id`

#### Price Entries
`stall_id`, `variety_id`, `user_id`, `price_per_kg`, `price_per_fruit`, `currency`, `quality_notes`, `proof_image`, `is_verified`, `latitude`, `longitude`, `reported_at`

#### Reviews
`stall_id`, `user_id`, `rating` (1-5), `quality_rating`, `price_rating`, `service_rating`, `cleanliness_rating`, `review_text`, `images` (JSON), `helpful_count`

## 🎨 Design System

### Color Palette

```
Primary (Durian Yellow): #F5C842
Secondary (Deep Green): #2D5016
Accent (Warm Orange): #FF8C42
```

See `tailwind.config.js` for the complete color scale.

## 🔐 User Roles

- **Guest:** View stalls, prices, reviews (read-only)
- **User:** Add stalls, report prices, write reviews
- **Moderator:** Edit/delete inappropriate content
- **Admin:** Full access, user management

## 🗺️ Routes

### Public Routes
- `GET /` - Dashboard with price table
- `GET /stalls` - Stall listing
- `GET /stalls/{slug}` - Stall details
- `GET /prices` - Recent price entries

### Authenticated Routes
- `POST /stalls` - Create stall
- `PUT /stalls/{slug}` - Update stall
- `DELETE /stalls/{slug}` - Delete stall
- `POST /prices` - Submit price entry

## 📝 Seeded Data

8 popular durian varieties including Musang King, D24, Black Thorn, Red Prawn, XO, Golden Phoenix, Green Bamboo, and Tekka (D17).

## 🐛 Known Issues

- Database migrations require MySQL/PostgreSQL or SQLite setup before first run
- Image upload functionality not yet implemented (Phase 2)
- Map integration pending (Phase 2)
- Review system views not yet created (Phase 2)

## 📄 License

This project is open-sourced software licensed under the MIT license.

---

**Version:** 1.0.0-mvp
**Last Updated:** November 17, 2025

For questions or support, please open an issue on GitHub.
