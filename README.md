# Bumpa E-Commerce Loyalty Program

A full-stack e-commerce loyalty program application where customers unlock achievements and earn badges for their purchases. Built with Laravel 12 and React 19.

## Features

- **Achievement System** - Unlock achievements based on purchase milestones
- **Badge Progression** - Earn badges (Beginner → Bronze → Silver → Gold → Platinum) as you collect achievements
- **Cashback Rewards** - Receive 300 Naira cashback when unlocking a new badge
- **Customer Dashboard** - View achievements, badges, and progress toward the next level
- **RESTful API** - Full API access to achievement and purchase data
- **Two-Factor Authentication** - Secure your account with TOTP-based 2FA

## Tech Stack

| Category | Technology |
|----------|------------|
| Backend | Laravel 12, PHP 8.2+ |
| Frontend | React 19, TypeScript 5.7 |
| Styling | Tailwind CSS 4.0 |
| Build Tool | Vite 7.0 |
| SSR Bridge | Inertia.js 2.0 |
| Database | MySQL / SQLite |
| Authentication | Laravel Fortify |
| UI Components | Radix UI, Headless UI |

## Requirements

- PHP 8.2 or higher
- Composer 2.x
- Node.js 18+ and npm
- MySQL 8.0+ or SQLite
- Git

## Installation

### 1. Clone the Repository

```bash
git clone <repository-url>
cd bumpa-assessment
```

### 2. Install PHP Dependencies

```bash
composer install
```

### 3. Environment Setup

```bash
cp .env.example .env
php artisan key:generate
```

### 4. Configure Database

Edit the `.env` file with your database credentials:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=bumpa
DB_USERNAME=root
DB_PASSWORD=your_password
```

Or use SQLite for quick local development:

```env
DB_CONNECTION=sqlite
# DB_DATABASE will default to database/database.sqlite
```

### 5. Run Migrations and Seeders

```bash
php artisan migrate
php artisan db:seed
```

### 6. Install Frontend Dependencies

```bash
npm install
```

### 7. Build Assets

```bash
npm run build
```

## Running the Application

### Development Mode

Start the full development environment (Laravel + Vite):

```bash
composer run dev
```

Or run them separately:

```bash
# Terminal 1: Laravel server
php artisan serve

# Terminal 2: Vite dev server
npm run dev
```

### Queue Worker

If your `.env` file has `QUEUE_CONNECTION=database` (which is the default), you need to run the queue worker to process background jobs like cashback payments:

```bash
php artisan queue:work
```

For development, you can also use:

```bash
php artisan queue:listen
```

> **Note:** Without running the queue worker, badge cashback rewards and other queued jobs will not be processed. The jobs will remain in the `jobs` table until a worker picks them up.

Access the application at `http://localhost:8000`

## API Documentation

### Authentication

The API endpoints are public for demonstration purposes. In production, add authentication middleware as needed.

### Endpoints

#### Get User Achievements Summary

```http
GET /api/users/{user}/achievements
```

**Response:**
```json
{
    "unlocked_achievements": ["First Purchase", "Getting Started"],
    "next_available_achievements": ["Regular Shopper", "Dedicated Customer"],
    "current_badge": "Bronze",
    "next_badge": "Silver",
    "remaining_to_unlock_next_badge": 2
}
```

#### Get Detailed Progress

```http
GET /api/users/{user}/achievements/progress
```

**Response:**
```json
{
    "achievements": [
        {
            "id": 1,
            "name": "First Purchase",
            "description": "Made your first purchase",
            "purchase_threshold": 1,
            "is_unlocked": true,
            "progress": 100
        }
    ],
    "badges": [
        {
            "id": 1,
            "name": "Bronze",
            "description": "Earned 2 achievements",
            "achievements_required": 2,
            "is_unlocked": true,
            "progress": 100
        }
    ],
    "stats": {
        "total_purchases": 5,
        "unlocked_achievements": 3,
        "total_achievements": 8,
        "unlocked_badges": 2,
        "total_badges": 5
    }
}
```

#### Record a Purchase

```http
POST /api/users/{user}/purchases
Content-Type: application/json

{
    "amount": 1500.00,
    "description": "Product purchase"
}
```

**Response:**
```json
{
    "message": "Purchase recorded successfully",
    "purchase": {
        "id": 1,
        "user_id": 1,
        "amount": "1500.00",
        "description": "Product purchase",
        "created_at": "2025-01-29T12:00:00.000000Z"
    }
}
```

#### List User Purchases

```http
GET /api/users/{user}/purchases
```

## Testing

Run the test suite:

```bash
php artisan test
```

Run specific tests:

```bash
php artisan test tests/Feature/AchievementTest.php
```

## Project Structure

```
bumpa-assessment/
├── app/
│   ├── Events/                 # PurchaseMade, AchievementUnlocked, BadgeUnlocked
│   ├── Http/Controllers/
│   │   └── Api/               # AchievementController, PurchaseController
│   ├── Listeners/             # CheckForAchievements, CheckForBadges, ProcessBadgeCashback
│   ├── Models/                # User, Achievement, Badge, Purchase
│   └── Services/              # AchievementService, PaymentService
├── database/
│   ├── migrations/            # Database schema
│   └── seeders/               # AchievementSeeder, BadgeSeeder
├── resources/
│   └── js/
│       ├── components/        # React components
│       ├── pages/             # Inertia pages (dashboard, achievements)
│       └── types/             # TypeScript type definitions
├── routes/
│   ├── api.php               # API routes
│   └── web.php               # Web routes
└── tests/
    └── Feature/              # Feature tests
```

## Event-Driven Architecture

The application uses Laravel's event system for loose coupling:

```
Purchase Made → Check for Achievements → Achievement Unlocked → Check for Badges → Badge Unlocked → Process Cashback (300 Naira)
```

## Default Achievements

| Achievement | Threshold |
|------------|-----------|
| First Purchase | 1 purchase |
| Getting Started | 3 purchases |
| Regular Shopper | 5 purchases |
| Dedicated Customer | 10 purchases |
| Shopping Enthusiast | 15 purchases |
| Power Buyer | 20 purchases |
| Elite Shopper | 30 purchases |
| Legendary Customer | 50 purchases |

## Default Badges

| Badge | Requirements |
|-------|-------------|
| Beginner | 0 achievements |
| Bronze | 2 achievements |
| Silver | 4 achievements |
| Gold | 6 achievements |
| Platinum | 8 achievements |

## License

This project is open-sourced software.
