<div align="center">

# EDGE SALON

### Salon Services · Appointment Booking · Online Store

A full-stack salon management and customer booking application built with Laravel and Vue 3.

[![Laravel](https://img.shields.io/badge/Laravel-10-FF2D20?logo=laravel&logoColor=white)](https://laravel.com/)
[![PHP](https://img.shields.io/badge/PHP-8.1%2B-777BB4?logo=php&logoColor=white)](https://www.php.net/)
[![Vue.js](https://img.shields.io/badge/Vue.js-3-4FC08D?logo=vuedotjs&logoColor=white)](https://vuejs.org/)
[![Vite](https://img.shields.io/badge/Vite-5-646CFF?logo=vite&logoColor=white)](https://vitejs.dev/)
[![MySQL](https://img.shields.io/badge/Database-MySQL-4479A1?logo=mysql&logoColor=white)](https://www.mysql.com/)
[![License](https://img.shields.io/badge/License-MIT-green.svg)](LICENSE)

</div>

---

## Overview

**EDGE SALON** is a web-based salon services and commerce application. It brings together customer account access, salon service discovery, appointment booking, team and gallery browsing, and an online product shopping workflow.

The application is organized as two main parts:

- **Backend:** Laravel 10 REST API, database operations, authentication, payment-related endpoints, and Filament integration.
- **Frontend:** Vue 3 single-page application built with Vite, Vue Router, and a component-based structure.

The repository also contains database migrations for the application's core data model.

## Features

### Customer experience

- Customer registration and login
- Forgot-password flow with OTP request and verification endpoints
- Browse salon services and service details
- Browse gallery images and team members
- Book appointments and view appointment status
- Access invoices and order history
- Browse products and product details
- Shopping cart, checkout, and order-status pages
- Contact form
- Customer notifications

### Store and payments

- Product catalogue and product categories
- Cart management and quantity updates
- Promo-code application and removal endpoints
- Order creation and order history
- Razorpay order-creation integration
- Invoice-related functionality

> Payment gateway credentials and provider-side configuration are required to use payment functionality. Never commit real keys or secrets.

### Administration and backend capabilities

- Laravel backend with API routes
- Filament 3 package included
- Backend controllers for appointments, authentication, carts, contact, galleries, invoices, notifications, orders, payments, products, promo codes, services, and teams
- Database migrations for users, services, galleries, teams, customers, appointments, invoices, products, carts, orders, payments, notifications, and related records

The exact availability of individual screens and actions depends on the configured routes, permissions, database records, and external services.

## Technology Stack

| Layer | Technologies |
|---|---|
| Backend | PHP 8.1+, Laravel 10 |
| Frontend | Vue 3, Vite 5, Vue Router 4 |
| Database | MySQL |
| UI | Ant Design Vue, Bootstrap 5, Bootstrap Icons, Heroicons |
| API requests | Axios |
| Authentication | Laravel Sanctum |
| Admin framework | Filament 3 |
| Payments | Razorpay PHP SDK |
| Realtime | Laravel Echo, Pusher, Laravel WebSockets package |
| Reporting and documents | DomPDF, jsPDF, jsPDF-AutoTable |
| Charts | Apache ECharts |
| Media | Spatie Laravel Media Library |

## Project Structure

```text
salon-project/
├── salon-backend/
│   ├── app/
│   │   └── Http/
│   │       └── Controllers/
│   ├── database/
│   │   ├── migrations/
│   │   └── seeders/
│   ├── routes/
│   │   ├── api.php
│   │   ├── channels.php
│   │   ├── console.php
│   │   └── web.php
│   ├── resources/
│   ├── public/
│   ├── .env.example
│   ├── artisan
│   └── composer.json
│
├── salon-frontend/
│   ├── src/
│   │   ├── assets/
│   │   ├── components/
│   │   ├── layouts/
│   │   ├── plugins/
│   │   ├── router/
│   │   ├── views/
│   │   ├── App.vue
│   │   └── main.js
│   ├── package.json
│   └── vite.config.js
│
└── README.md
```

## Application Pages

The Vue router currently defines the following customer-facing pages:

| Page | Route |
|---|---|
| Home | `/` |
| Services | `/services` |
| Service details | `/services/:id` |
| Gallery | `/gallery` |
| Team | `/team` |
| Team member details | `/team/:id` |
| Appointment booking | `/book` |
| Appointment status | `/status` |
| Invoice | `/invoice` |
| Order history | `/orders` |
| Login | `/login` |
| Registration | `/register` |
| Products | `/products` |
| Product details | `/products/:id` |
| Cart | `/cart` |
| Checkout | `/checkout/:cart_id` |
| Order status | `/order-status/:id` |
| Contact | `/contact` |
| Forgot password | `/forgot-password` |

Some routes require an authenticated customer session.

## Backend API

The API is defined in `salon-backend/routes/api.php`. The routes include:

| Area | Example endpoints |
|---|---|
| Authentication | `POST /api/register`, `POST /api/login` |
| Password recovery | `POST /api/forgot-password/request-otp`, `/verify-otp`, `/reset` |
| Services | `GET /api/services`, `GET /api/services/{id}` |
| Featured content | `GET /api/featured-services`, `/featured-gallery`, `/featured-teams`, `/featured-products` |
| Gallery and team | `GET /api/gallery-images`, `GET /api/team-members` |
| Products | `GET /api/products`, `GET /api/products/{id}` |
| Appointments | `POST /api/store-appointment`, `GET /api/appointments` |
| Cart | `GET /api/cart`, `POST /api/cart`, `PUT /api/cart/{item}` |
| Orders | `POST /api/store/orders`, `GET /api/orders` |
| Payments | `POST /api/create-razorpay-order` |
| Invoices | `GET /api/invoices` |
| Notifications | `GET /api/user/notifications` |
| Contact | `POST /api/contact` |

Several routes are protected by Laravel Sanctum authentication. Refer to `routes/api.php` for the complete route definitions and HTTP methods.

## Getting Started

Follow these instructions to run the application locally on Windows.

### Prerequisites

Install the following:

- PHP 8.1 or later
- Composer
- Node.js and npm
- MySQL (XAMPP can be used on Windows)
- Git

The versions used during local setup included PHP 8.2, Laravel 10.48, Composer 2.8, and Node.js/npm. Other compatible versions may work depending on package requirements.

### 1. Clone the repository

```bash
git clone https://github.com/AmanShetty6/Saloon-Project-main.git
cd Saloon-Project-main
```

### 2. Configure the Laravel backend

```bash
cd salon-backend
composer install
```

Create your local environment file:

```bash
copy .env.example .env
```

On PowerShell, the equivalent is:

```powershell
Copy-Item .env.example .env
```

Generate an application key:

```bash
php artisan key:generate
```

Open `salon-backend/.env` and configure the local application and database settings. For a typical XAMPP MySQL setup, the relevant values may look like:

```dotenv
APP_NAME="EDGE SALON"
APP_ENV=local
APP_DEBUG=true
APP_URL=http://127.0.0.1:8000

DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=saloon
DB_USERNAME=root
DB_PASSWORD=
```

Use the database name, username, and password configured on your own machine. The example above assumes a local XAMPP installation with the default root account and no password; change it if your MySQL setup differs.

### 3. Create the database

Start MySQL from XAMPP or your local MySQL service.

Create an empty database named `saloon` using phpMyAdmin or the MySQL command line. Ensure that the database name matches `DB_DATABASE` in `.env`.

### 4. Run database migrations

From `salon-backend`, run:

```bash
php artisan migrate
```

This creates the database tables defined by the migration files.

The repository's `DatabaseSeeder.php` currently contains no active sample-data insertion statements. The application may therefore need records to be added through its available application workflows or administrative tools.

Do not use `php artisan migrate:fresh` on a database containing data you need to preserve: it drops existing tables before rebuilding them.

### 5. Start the backend

```bash
php artisan serve
```

By default, Laravel serves the backend at:

```text
http://127.0.0.1:8000
```

Keep this terminal running.

### 6. Install and start the frontend

Open a second terminal:

```bash
cd salon-frontend
npm install
npm run dev
```

Vite prints the local frontend URL in the terminal (commonly `http://localhost:5173`).

Keep this terminal running as well.

### 7. Configure integrations

Depending on the features you intend to use, configure the relevant environment values in the backend `.env` file:

- SMTP mail settings for email delivery and OTP workflows
- Razorpay credentials for payment processing
- Pusher/broadcasting settings for realtime features
- Redis or other services only if enabled by your local configuration

Use test credentials while developing. Do not commit `.env` files, private keys, passwords, or production credentials.

## Admin Access

The backend dependencies include Filament 3. If the Filament panel is enabled and configured in the application, an authorized administrator can be created with:

```bash
php artisan make:filament-user
```

Follow the prompts to enter the administrator's name, email, and password. The default Filament panel path is commonly `/admin`, but confirm the panel configuration in the project before relying on that URL.

Creating a Filament user does not automatically configure every application role or permission. Follow the project's configured authorization rules.

## Environment and Security

- Keep `.env` files private and out of version control.
- Use `.env.example` only as a template with placeholder values.
- Never publish database passwords, application keys, SMTP passwords, Razorpay secrets, or Pusher secrets.
- Use test payment credentials for local development.
- Set `APP_DEBUG=false` in production.
- Configure HTTPS, secure cookies, trusted domains, and production database credentials before deployment.
- Review authorization and validation rules before exposing the application publicly.

## Screenshots

Screenshots can be added here to showcase the customer website, booking flow, product store, and administrative interface.

Suggested repository location:

```text
docs/
└── screenshots/
    ├── home.png
    ├── services.png
    ├── booking.png
    ├── products.png
    └── admin.png
```

Replace these suggested names with actual screenshots captured from the running application. Do not add customer personal information or sensitive records to screenshots.

## Development Notes

- Backend dependencies are managed with Composer.
- Frontend dependencies are managed with npm.
- Backend routes are defined in `salon-backend/routes`.
- Frontend navigation is defined in `salon-frontend/src/router`.
- Database schema changes are maintained in `salon-backend/database/migrations`.

## Contributing

Contributions and suggestions are welcome.

1. Fork the repository.
2. Create a feature branch.
3. Make and test your changes.
4. Submit a pull request describing the changes.

Please avoid committing generated dependencies, build output, local environment files, or secrets.

## License

This project is distributed under the MIT License. See the [`LICENSE`](LICENSE) file for details.

---

<div align="center">

**EDGE SALON**

*Salon services and shopping in one place.*

</div>
