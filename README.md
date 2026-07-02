# Laravel E-commerce Backend API

A RESTful API backend for an e-commerce system built with Laravel 12, featuring product management, user authentication, shopping cart, wishlist, orders, and reviews.

## Tech Stack

- **Laravel 12.0** - PHP web framework
- **PHP 8.2+** - Server-side scripting language
- **Laravel Sanctum** - API authentication
- **L5-Swagger** - API documentation generator
- **MySQL** - Database (configurable)

## Features

- User authentication (register, login, profile management)
- Product browsing and search
- Category management
- Shopping cart functionality
- Wishlist management
- Order processing and checkout
- Product reviews and ratings
- Admin dashboard for managing products and categories
- API documentation with Swagger

## Prerequisites

- PHP 8.2 or higher
- Composer
- MySQL or compatible database
- Node.js and npm (for frontend build)

## Installation

### Quick start on Windows / PowerShell

PowerShell on this machine blocks `npm.ps1`, so use `npm.cmd` for Node commands:

```bash
composer install
npm.cmd install
php artisan key:generate
php artisan migrate
php artisan storage:link
npm.cmd run build
php artisan serve
```

The app runs at `http://127.0.0.1:8000` by default. Use `composer test` to verify the Laravel test suite.

1. Install PHP dependencies:
   ```bash
   composer install
   ```

2. Copy environment configuration:
   ```bash
   copy .env.example .env
   ```

3. Generate application key:
   ```bash
   php artisan key:generate
   ```

4. Configure database connection in `.env`:
   ```env
   DB_CONNECTION=mysql
   DB_HOST=127.0.0.1
   DB_PORT=3306
   DB_DATABASE=your_database
   DB_USERNAME=your_username
   DB_PASSWORD=your_password
   ```

5. Run database migrations:
   ```bash
   php artisan migrate
   ```

6. (Optional) Seed the database with sample data:
   ```bash
   php artisan db:seed
   ```

## Running the Application

Start the Laravel development server:
```bash
php artisan serve
```

The API will be available at `http://localhost:8000`

## API Endpoints

### Public Endpoints

| Method | Endpoint | Description |
|--------|----------|-------------|
| POST | `/api/register` | Register a new user |
| POST | `/api/login` | Login user |
| GET | `/api/categories` | Get all categories |
| GET | `/api/categories/{id}` | Get specific category |
| GET | `/api/products` | Get all products |
| GET | `/api/products/{id}` | Get specific product |
| GET | `/api/products/search/{query}` | Search products |
| GET | `/api/products/{productId}/reviews` | Get product reviews |

### Protected Endpoints (Require Authentication)

| Method | Endpoint | Description |
|--------|----------|-------------|
| POST | `/api/logout` | Logout user |
| GET | `/api/profile` | Get user profile |
| PUT | `/api/profile` | Update user profile |
| PUT | `/api/change-password` | Change user password |
| POST | `/api/categories` | Create category (admin) |
| PUT | `/api/categories/{id}` | Update category (admin) |
| DELETE | `/api/categories/{id}` | Delete category (admin) |
| POST | `/api/products` | Create product (admin) |
| PUT | `/api/products/{id}` | Update product (admin) |
| DELETE | `/api/products/{id}` | Delete product (admin) |
| GET | `/api/wishlist` | Get user's wishlist |
| POST | `/api/wishlist` | Add to wishlist |
| DELETE | `/api/wishlist/{id}` | Remove from wishlist |
| GET | `/api/cart` | Get user's cart |
| POST | `/api/cart` | Add to cart |
| PUT | `/api/cart/{id}` | Update cart item |
| DELETE | `/api/cart/{id}` | Remove from cart |
| POST | `/api/checkout` | Process checkout |
| GET | `/api/orders` | Get user's orders |
| GET | `/api/orders/{id}` | Get specific order |
| POST | `/api/reviews` | Add product review |

## Database Structure

### Tables

- **users** - User accounts
- **products** - Product information
- **categories** - Product categories
- **carts** - Shopping cart items
- **wishlists** - User wishlist items
- **orders** - Order records
- **order_items** - Individual order items
- **reviews** - Product reviews and ratings

## Development Commands

```bash
# Run tests
composer test

# Start development server with hot reload
composer dev

# Run database migrations
php artisan migrate

# Rollback last migration
php artisan migrate:rollback

# Clear cache
php artisan cache:clear

# Generate Swagger documentation
php artisan l5-swagger:generate
```

## Project Structure

```
backend/
├── app/
│   ├── Http/
│   │   ├── Controllers/
│   │   │   ├── Api/              # API controllers
│   │   │   │   ├── AuthController.php
│   │   │   │   ├── CartController.php
│   │   │   │   ├── CategoryController.php
│   │   │   │   ├── OrderController.php
│   │   │   │   ├── ProductController.php
│   │   │   │   ├── ReviewController.php
│   │   │   │   └── WishlistController.php
│   │   │   └── ProductController.php
│   │   └── Middleware/
│   └── Models/
│       ├── Cart.php
│       ├── Category.php
│       ├── Order.php
│       ├── OrderItem.php
│       ├── Product.php
│       ├── Review.php
│       ├── User.php
│       └── Wishlist.php
├── database/
│   ├── migrations/
│   └── seeders/
├── routes/
│   ├── api.php                   # API routes
│   └── web.php                   # Web routes
└── resources/
    └── views/
        ├── layouts/
        │   └── app.blade.php
        ├── dashboard.blade.php
        ├── products/
        │   ├── create.blade.php
        │   ├── edit.blade.php
        │   └── list.blade.php
        ├── orders.blade.php
        └── user.blade.php
```

## Authentication

The API uses Laravel Sanctum for authentication. Include the Bearer token in the Authorization header:

```
Authorization: Bearer {your-token}
```

## Testing

Run the test suite:
```bash
composer test
```

## License

MIT License
