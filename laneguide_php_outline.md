# Lane Guide PHP Development Outline

## Website Overview

**Lane Guide** is a subscription-based lender/banking directory service (established 1957) that provides:
- Database of 160,000+ lenders (open and closed institutions)
- Lender contact information, payoff details, REO contacts, trustees
- Cross-references for closed/merged institutions
- Specialized search tools for financial industry professionals

**Target Users**: Attorneys, Trustees, Escrow Officers, Loan Processors, Mortgage Brokers, Note Buyers, Asset Managers

---

## Main Features List

### Public Features
- Homepage with service overview
- Product/pricing information
- User registration
- Login/authentication
- Password recovery
- Contact page

### Subscriber Features (Search Toolbox)
1. **Lender Search** - Advanced name/location search
2. **Lender/Trustee Lookup** - Direct lookup by name or ID
3. **REO Asset Manager Search** - Find REO contacts
4. **Payoff Location (DemandFast)** - Locate payoff departments
5. **Deposit Verification (VOD)** - Find VOD contacts
6. **Routing Number Search** - Bank routing lookup
7. **Lending Type Search** - Filter by lending type
8. **Successor History (LenderTrace)** - Track merged/closed lenders
9. **Performance Dashboard** - User search analytics
10. **Reverse Search** - Search by phone/fax numbers

---

## Recommended PHP Project Structure

```
laneguide/
├── public/                     # Web root
│   ├── index.php              # Front controller
│   ├── assets/
│   │   ├── css/
│   │   ├── js/
│   │   └── images/
│   └── .htaccess
├── app/
│   ├── Controllers/
│   │   ├── HomeController.php
│   │   ├── AuthController.php
│   │   ├── SearchController.php
│   │   ├── LenderController.php
│   │   ├── AccountController.php
│   │   └── AdminController.php
│   ├── Models/
│   │   ├── User.php
│   │   ├── Subscription.php
│   │   ├── Lender.php
│   │   ├── LenderContact.php
│   │   ├── LenderHistory.php
│   │   └── SearchLog.php
│   ├── Views/
│   │   ├── layouts/
│   │   │   └── main.php
│   │   ├── home/
│   │   ├── auth/
│   │   ├── search/
│   │   ├── lender/
│   │   └── account/
│   └── Middleware/
│       ├── AuthMiddleware.php
│       └── SubscriptionMiddleware.php
├── config/
│   ├── database.php
│   ├── app.php
│   └── routes.php
├── database/
│   ├── migrations/
│   └── seeds/
├── storage/
│   └── logs/
└── vendor/                     # Composer dependencies
```

---

## Database Schema

### Core Tables

```sql
-- Users & Authentication
CREATE TABLE users (
    id INT PRIMARY KEY AUTO_INCREMENT,
    email VARCHAR(255) UNIQUE NOT NULL,
    password_hash VARCHAR(255) NOT NULL,
    first_name VARCHAR(100),
    last_name VARCHAR(100),
    company VARCHAR(255),
    phone VARCHAR(50),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    last_login TIMESTAMP,
    is_active BOOLEAN DEFAULT TRUE
);

-- Subscriptions
CREATE TABLE subscriptions (
    id INT PRIMARY KEY AUTO_INCREMENT,
    user_id INT NOT NULL,
    plan_type ENUM('single', 'multi_2', 'multi_3') NOT NULL,
    price DECIMAL(10,2),
    start_date DATE NOT NULL,
    end_date DATE NOT NULL,
    status ENUM('active', 'expired', 'cancelled') DEFAULT 'active',
    FOREIGN KEY (user_id) REFERENCES users(id)
);

-- Lenders (Main Data)
CREATE TABLE lenders (
    id INT PRIMARY KEY AUTO_INCREMENT,
    name VARCHAR(255) NOT NULL,
    dba_name VARCHAR(255),
    lender_type ENUM('bank', 'credit_union', 'mortgage_co', 'finance_co', 'servicer') NOT NULL,
    status ENUM('open', 'closed', 'merged') DEFAULT 'open',
    charter_number VARCHAR(50),
    routing_number VARCHAR(20),
    main_phone VARCHAR(50),
    main_fax VARCHAR(50),
    toll_free VARCHAR(50),
    website VARCHAR(255),
    address VARCHAR(255),
    city VARCHAR(100),
    state VARCHAR(2),
    zip VARCHAR(20),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    INDEX idx_name (name),
    INDEX idx_state (state),
    INDEX idx_routing (routing_number)
);

-- Lender Departments/Contacts
CREATE TABLE lender_contacts (
    id INT PRIMARY KEY AUTO_INCREMENT,
    lender_id INT NOT NULL,
    department ENUM('payoff', 'reo', 'loss_mitigation', 'loan_service', 'vod', 'wholesale', 'trustee') NOT NULL,
    contact_name VARCHAR(255),
    phone VARCHAR(50),
    fax VARCHAR(50),
    email VARCHAR(255),
    address VARCHAR(255),
    notes TEXT,
    FOREIGN KEY (lender_id) REFERENCES lenders(id)
);

-- Closed Lender History (Successor Tracking)
CREATE TABLE lender_history (
    id INT PRIMARY KEY AUTO_INCREMENT,
    original_lender_id INT NOT NULL,
    successor_lender_id INT,
    event_type ENUM('closed', 'merged', 'acquired', 'renamed') NOT NULL,
    event_date DATE,
    notes TEXT,
    FOREIGN KEY (original_lender_id) REFERENCES lenders(id),
    FOREIGN KEY (successor_lender_id) REFERENCES lenders(id)
);

-- Search Logs (for dashboard/analytics)
CREATE TABLE search_logs (
    id INT PRIMARY KEY AUTO_INCREMENT,
    user_id INT NOT NULL,
    search_type VARCHAR(50),
    search_query TEXT,
    results_count INT,
    searched_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id)
);
```

---

## Key Routes

| Method | Route | Controller | Description |
|--------|-------|------------|-------------|
| GET | `/` | HomeController@index | Homepage |
| GET | `/about` | HomeController@about | About page |
| GET | `/products` | HomeController@products | Pricing/subscribe |
| GET | `/login` | AuthController@showLogin | Login form |
| POST | `/login` | AuthController@login | Process login |
| GET | `/logout` | AuthController@logout | Logout |
| GET | `/register` | AuthController@showRegister | Registration form |
| POST | `/register` | AuthController@register | Process registration |
| GET | `/forgot-password` | AuthController@forgotPassword | Password recovery |
| GET | `/search` | SearchController@index | Search menu (auth) |
| GET | `/search/lender` | SearchController@lenderSearch | Lender name search |
| GET | `/search/reo` | SearchController@reoSearch | REO contact search |
| GET | `/search/payoff` | SearchController@payoffSearch | Payoff location |
| GET | `/search/routing` | SearchController@routingSearch | Routing number lookup |
| GET | `/search/successor` | SearchController@successorSearch | Closed lender history |
| GET | `/lender/{id}` | LenderController@show | Lender detail page |
| GET | `/account` | AccountController@index | Account dashboard |
| GET | `/account/subscription` | AccountController@subscription | Subscription management |
| GET | `/dashboard` | AccountController@dashboard | Search analytics |

---

## Key Implementation Considerations

### 1. Authentication & Security
- "Use PHP's `password_hash()` and `password_verify()` for passwords"
- Implement session-based authentication with CSRF protection
- Add rate limiting on login attempts
- "Use prepared statements for all DB queries (PDO)"

### 2. Subscription Management
- Check subscription status on every protected route
- Implement grace period for expired subscriptions
- Store subscription renewal reminders

### 3. Search Performance
- Add full-text indexes on lender name fields
- Implement search result caching (Redis/Memcached)
- Use pagination for large result sets
- Log searches for analytics dashboard

### 4. Data Import
- Create CLI scripts for bulk data import
- Support CSV/Excel import for lender updates
- Track data freshness with `updated_at` timestamps

### 5. Recommended PHP Packages (Composer)
```json
{
    "require": {
        "vlucas/phpdotenv": "^5.0",
        "monolog/monolog": "^3.0",
        "phpmailer/phpmailer": "^6.0",
        "stripe/stripe-php": "^10.0"
    }
}
```

### 6. Environment Variables (.env)
```
DB_HOST=localhost
DB_NAME=laneguide
DB_USER=root
DB_PASS=secret
APP_ENV=development
APP_URL=http://localhost
STRIPE_KEY=sk_test_xxx
MAIL_HOST=smtp.example.com
```

---

## Development Priority Order

1. **Phase 1**: Auth system (login, register, password reset)
2. **Phase 2**: Basic lender database + simple search
3. **Phase 3**: Subscription/payment integration
4. **Phase 4**: Advanced search features (REO, payoff, etc.)
5. **Phase 5**: Dashboard & analytics
6. **Phase 6**: Admin panel for data management

---

## Quick Start Commands

```bash
# Create project
composer init
composer require vlucas/phpdotenv

# Setup database
mysql -u root -p -e "CREATE DATABASE laneguide"
mysql -u root -p laneguide < database/schema.sql

# Start development server
php -S localhost:8000 -t public
```
