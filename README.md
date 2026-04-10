# CanCard E-Commerce Platform

A comprehensive B2B e-commerce platform built with Laravel 8, designed for selling products and services with advanced features including multi-currency support, customer-specific pricing, quote management, and more.

## Features

### Core E-Commerce
- **Product Management**: Categories, subcategories, product galleries, and options
- **Shopping Cart**: Add to cart, mini cart, save for later functionality
- **Checkout Process**: Multi-step checkout with address management
- **Order Management**: Complete order lifecycle with tracking and invoicing
- **Quote System**: Request and manage quotes for products

### Advanced Features
- **Multi-Currency Support**: Dynamic currency switching with customer preferences
- **Customer-Specific Pricing**: Special pricing for different customer types
- **Coupon System**: Discount coupons with usage limits and validation
- **Wishlist/Favorites**: Save favorite products for later purchase
- **Reviews & Ratings**: Customer product reviews with moderation

### User Management
- **Admin Panel**: Complete admin dashboard with role-based permissions
- **Customer Accounts**: User registration, profiles, and order history
- **Address Management**: Multiple shipping and billing addresses
- **Role-Based Access**: Super admin, admin, and customer roles

### Content Management
- **Blog/News**: News articles with categories and SEO-friendly URLs
- **Product Advice**: AI-powered product recommendations
- **Contact Forms**: Contact requests with OTP verification
- **File Management**: Integrated file manager for media uploads

### Technical Features
- **Payment Integration**: Stripe payment gateway integration
- **SMS Integration**: Plivo SMS service for notifications
- **PDF Generation**: Invoice and document generation with DomPDF
- **Image Recognition**: OpenAI integration for product image recognition
- **SEO Optimized**: Sitemaps, meta tags, and clean URLs

## Technology Stack

- **Backend**: Laravel 8 (PHP 7.4+)
- **Frontend**: Blade templates with Bootstrap 4
- **Database**: MySQL with Eloquent ORM
- **Authentication**: Laravel Sanctum
- **Real-time**: Livewire for dynamic components
- **File Management**: Laravel Filemanager
- **PDF Generation**: DomPDF
- **Payment**: Stripe
- **SMS**: Plivo
- **AI**: OpenAI API

## Installation

### Prerequisites
- PHP 7.4 or higher
- MySQL 5.7 or higher
- Composer
- Node.js and NPM

### Setup Instructions

1. **Clone the repository**
   ```bash
   git clone <repository-url>
   cd cancard
   ```

2. **Install dependencies**
   ```bash
   composer install
   npm install
   ```

3. **Environment configuration**
   ```bash
   cp .env.example .env
   php artisan key:generate
   ```

4. **Configure database**
   - Update `.env` file with your database credentials
   - Create database and run migrations:
   ```bash
   php artisan migrate
   ```

5. **Seed the database**
   ```bash
   php artisan db:seed
   ```

6. **Create storage link**
   ```bash
   php artisan storage:link
   ```

7. **Compile assets**
   ```bash
   npm run dev
   ```

8. **Start the development server**
   ```bash
   php artisan serve
   ```

## Configuration

### Required Environment Variables
```env
APP_NAME="CanCard"
APP_ENV=local
APP_KEY=base64:your-app-key
APP_DEBUG=true
APP_URL=http://localhost

DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=cancard
DB_USERNAME=your-username
DB_PASSWORD=your-password

STRIPE_KEY=your-stripe-key
STRIPE_SECRET=your-stripe-secret

PLIVO_AUTH_ID=your-plivo-auth-id
PLIVO_AUTH_TOKEN=your-plivo-auth-token

OPENAI_API_KEY=your-openai-api-key
```

### S3 Bucket Storage
Use S3 for uploads by setting these values in `.env`:

```env
FILESYSTEM_DRIVER=s3
AWS_ACCESS_KEY_ID=your-access-key
AWS_SECRET_ACCESS_KEY=your-secret-key
AWS_DEFAULT_REGION=us-east-1
AWS_BUCKET=your-bucket-name
AWS_URL=
AWS_ENDPOINT=
AWS_USE_PATH_STYLE_ENDPOINT=false
```

- Keep `AWS_ENDPOINT` empty for AWS S3.
- For S3-compatible providers (e.g. MinIO, DigitalOcean Spaces), set `AWS_ENDPOINT` and change `AWS_USE_PATH_STYLE_ENDPOINT` if needed.
- After updating env values, run:
  - `php artisan config:clear`
  - `php artisan config:cache`

## Project Structure

```
├── app/
│   ├── Http/Controllers/
│   │   ├── Backend/          # Admin panel controllers
│   │   └── Frontend/         # Public-facing controllers
│   ├── Models/               # Eloquent models
│   └── Services/             # Business logic services
├── database/
│   ├── migrations/           # Database migrations
│   └── seeders/              # Database seeders
├── resources/
│   ├── views/
│   │   ├── backend/          # Admin panel views
│   │   └── frontend/         # Public-facing views
│   └── lang/                 # Localization files
├── public/                   # Public assets and entry point
└── storage/                  # File storage
```

## Key Features in Detail

### Admin Panel
- Dashboard with analytics
- Product and category management
- Order and quote management
- Customer management with pricing tiers
- Coupon and promotion management
- Content management (news, blog)
- User role and permission management

### Customer Experience
- Product browsing with advanced search
- Shopping cart with saved items
- Quote requests for custom pricing
- Order tracking and history
- Account management with multiple addresses
- Wishlist and product reviews

### Security Features
- Role-based access control
- Input validation and sanitization
- CSRF protection
- SQL injection prevention
- XSS protection
- Rate limiting for sensitive endpoints

## API Endpoints

The application provides RESTful APIs for:
- Product catalog
- Shopping cart operations
- Checkout process
- User authentication
- Order management
- Currency switching

## Contributing

1. Fork the repository
2. Create a feature branch
3. Make your changes
4. Run tests and ensure code quality
5. Submit a pull request

## License

This project is licensed under the MIT License.

## Support

For support and questions, please contact the development team.

---

**Note**: This is a production-ready e-commerce platform with advanced features. Ensure proper security configurations before deploying to production.
