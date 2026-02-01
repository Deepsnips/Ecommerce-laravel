# Laravel E-Commerce Store with Order Tracking

A production-quality E-Commerce Store built with Laravel 10, featuring role-based authentication, product management, shopping cart, order tracking, and REST APIs.

## 🚀 Features

### User Roles
- **Admin**: Manage products, categories, and orders
- **Customer**: Browse products, add to cart, place orders, and track order status

### Core Modules

#### Authentication
- User registration and login
- Role-based access control
- Protected routes with middleware

#### Product Management (Admin)
- CRUD operations for products
- Product fields: name, description, price, stock_quantity, category, image, status
- Image upload functionality
- Product listing with pagination

#### Category Management (Admin)
- CRUD operations for categories
- Category-product relationship

#### Shopping Cart (Customer)
- Session-based cart system
- Add/update/remove items
- Cart summary with totals

#### Checkout & Orders
- Place orders (COD - Cash on Delivery)
- Automatic stock reduction
- Order number generation
- Order status management

#### Order Tracking (Customer)
- View order history
- Order details with status timeline
- Real-time status updates

#### Admin Dashboard
- Total orders count
- Total revenue
- Pending orders
- Recent orders list
- Order status update functionality

#### REST APIs
- Product listing API
- Order listing API (authenticated)
- Order details API (authenticated)
- JSON responses using API Resources

## 🛠️ Tech Stack

- **Laravel 10** (PHP 8.2)
- **MySQL** Database
- **Blade Templates** for views
- **Tailwind CSS** for styling
- **Laravel Breeze** for authentication
- **Laravel Sanctum** for API authentication
- **REST APIs** with JSON responses

## 📋 Prerequisites

- PHP >= 8.2
- Composer
- MySQL
- Node.js & NPM (for frontend assets)

## 🔧 Installation

1. **Clone the repository**
   ```bash
   git clone <repository-url>
   cd curser
   ```

2. **Install dependencies**
   ```bash
   composer install
   npm install
   ```

3. **Environment setup**
   ```bash
   cp .env.example .env
   php artisan key:generate
   ```

4. **Configure database**
   Edit `.env` file and set your database credentials:
   ```env
   DB_CONNECTION=mysql
   DB_HOST=127.0.0.1
   DB_PORT=3306
   DB_DATABASE=your_database_name
   DB_USERNAME=your_username
   DB_PASSWORD=your_password
   ```

5. **Run migrations and seeders**
   ```bash
   php artisan migrate
   php artisan db:seed
   ```

6. **Create storage link**
   ```bash
   php artisan storage:link
   ```

7. **Build frontend assets**
   ```bash
   npm run build
   ```

8. **Start the development server**
   ```bash
   php artisan serve
   ```

## 👤 Default Credentials

### Admin User
- **Email**: admin@example.com
- **Password**: password

### Customer
Register a new account through the registration page. All new registrations are assigned the "customer" role by default.

## 📁 Project Structure

```
app/
├── Http/
│   ├── Controllers/
│   │   ├── Admin/          # Admin controllers
│   │   ├── Customer/        # Customer controllers
│   │   ├── Api/            # API controllers
│   │   └── Auth/           # Authentication controllers
│   ├── Requests/           # Form request validation
│   ├── Resources/          # API resources
│   └── Middleware/         # Custom middleware
├── Models/                  # Eloquent models
└── Services/                # Business logic services
    ├── CartService.php
    └── OrderService.php

database/
├── migrations/              # Database migrations
└── seeders/                 # Database seeders

resources/
└── views/
    ├── admin/              # Admin views
    ├── customer/           # Customer views
    └── layouts/            # Layout components

routes/
├── web.php                 # Web routes
└── api.php                 # API routes
```

## 🔌 API Endpoints

### Public Endpoints

#### Get Products
```
GET /api/products
```

**Response:**
```json
{
  "data": [
    {
      "id": 1,
      "name": "Product Name",
      "description": "Product description",
      "price": 99.99,
      "stock_quantity": 50,
      "category": {
        "id": 1,
        "name": "Category Name"
      },
      "image_url": "http://example.com/storage/products/image.jpg",
      "status": "active",
      "created_at": "2024-01-01T00:00:00.000000Z",
      "updated_at": "2024-01-01T00:00:00.000000Z"
    }
  ],
  "links": {...},
  "meta": {...}
}
```

### Protected Endpoints (Require Sanctum Authentication)

#### Get User Orders
```
GET /api/orders
Headers: Authorization: Bearer {token}
```

**Response:**
```json
{
  "data": [
    {
      "id": 1,
      "order_number": "ORD-2024-0001",
      "user": {
        "id": 1,
        "name": "John Doe",
        "email": "john@example.com"
      },
      "total_amount": 199.98,
      "status": "pending",
      "order_items": [
        {
          "id": 1,
          "product": {...},
          "quantity": 2,
          "price": 99.99,
          "subtotal": 199.98
        }
      ],
      "created_at": "2024-01-01T00:00:00.000000Z",
      "updated_at": "2024-01-01T00:00:00.000000Z"
    }
  ]
}
```

#### Get Order Details
```
GET /api/orders/{id}
Headers: Authorization: Bearer {token}
```

**Response:**
```json
{
  "data": {
    "id": 1,
    "order_number": "ORD-2024-0001",
    "user": {...},
    "total_amount": 199.98,
    "status": "pending",
    "order_items": [...],
    "created_at": "2024-01-01T00:00:00.000000Z",
    "updated_at": "2024-01-01T00:00:00.000000Z"
  }
}
```

### API Authentication

To authenticate API requests, first obtain a token:

```
POST /sanctum/token
Content-Type: application/json

{
  "email": "user@example.com",
  "password": "password",
  "device_name": "mobile"
}
```

Then include the token in subsequent requests:
```
Authorization: Bearer {token}
```

## 🗄️ Database Schema

### Tables
- **users**: User accounts with role assignment
- **roles**: User roles (admin, customer)
- **categories**: Product categories
- **products**: Product catalog
- **orders**: Customer orders
- **order_items**: Order line items

### Relationships
- User belongsTo Role
- Category hasMany Products
- Product belongsTo Category
- Order belongsTo User, hasMany OrderItems
- OrderItem belongsTo Order, belongsTo Product

## 🎨 Code Architecture

### Clean Architecture Principles
- **Controllers**: Handle HTTP requests only
- **Services**: Contain business logic (CartService, OrderService)
- **Form Requests**: Handle validation
- **Models**: Eloquent relationships and data access
- **Blade Views**: UI presentation only
- **API Resources**: Transform data for API responses

### Key Services

#### CartService
- `addToCart()`: Add product to cart
- `updateCart()`: Update cart item quantity
- `removeFromCart()`: Remove item from cart
- `getCart()`: Get cart items
- `getCartTotal()`: Calculate cart total
- `clearCart()`: Clear cart after order

#### OrderService
- `generateOrderNumber()`: Generate unique order numbers
- `createOrder()`: Create order from cart
- `updateOrderStatus()`: Update order status
- `reduceStock()`: Reduce product stock after order

## 🧪 Testing

Run the test suite:
```bash
php artisan test
```

## 📝 License

This project is open-sourced software licensed under the [MIT license](https://opensource.org/licenses/MIT).

## 👨‍💻 Development

### Running Migrations
```bash
php artisan migrate
php artisan migrate:fresh --seed
```

### Creating New Components
```bash
# Controller
php artisan make:controller ControllerName

# Model with Migration
php artisan make:model ModelName -m

# Request
php artisan make:request RequestName

# Resource
php artisan make:resource ResourceName
```

### Building Assets
```bash
# Development
npm run dev

# Production
npm run build
```

## 🐛 Troubleshooting

### Storage Link Issue
If images are not displaying:
```bash
php artisan storage:link
```

### Permission Issues
```bash
chmod -R 775 storage bootstrap/cache
```

### Clear Cache
```bash
php artisan cache:clear
php artisan config:clear
php artisan route:clear
php artisan view:clear
```

## 📞 Support

For issues and questions, please open an issue on the repository.

---

**Built with ❤️ using Laravel 10**
