<div align="center">

<p align="center">
  <img src="assets/edge-salon-banner.svg" alt="EDGE SALON management and customer experience platform" width="100%" />
</p>

# EDGE SALON
### Salon Services · Appointment Booking · Online Store

**A connected salon experience — from discovering services to booking appointments and shopping for products.**

<p>
  <img src="https://img.shields.io/badge/Project-Full--Stack%20Web%20Application-172554?style=for-the-badge" alt="Full Stack Web Application">
  <img src="https://img.shields.io/badge/Backend-Laravel%2010-FF2D20?style=for-the-badge&logo=laravel&logoColor=white" alt="Laravel 10">
  <img src="https://img.shields.io/badge/Frontend-Vue%203-42B883?style=for-the-badge&logo=vuedotjs&logoColor=white" alt="Vue 3">
  <img src="https://img.shields.io/badge/Build-Vite%205-646CFF?style=for-the-badge&logo=vite&logoColor=white" alt="Vite 5">
  <img src="https://img.shields.io/badge/Database-MySQL-4479A1?style=for-the-badge&logo=mysql&logoColor=white" alt="MySQL">
</p>

<p>
  <a href="#-overview">Overview</a> •
  <a href="#-key-features">Features</a> •
  <a href="#-technology-stack">Tech Stack</a> •
  <a href="#-architecture">Architecture</a> •
  <a href="#-getting-started">Setup</a> •
  <a href="#-screenshots">Screenshots</a>
</p>

</div>

---

## ✨ Overview

**EDGE SALON** is a full-stack web application that brings salon discovery, appointment booking, customer accounts, and product shopping together in one place.

Customers can explore salon services, view the team and gallery, create an account, book appointments, check appointment status, browse products, manage a shopping cart, and access order and invoice-related pages.

The application is built with **Laravel 10** on the backend and **Vue 3 + Vite** on the frontend. Laravel provides REST API endpoints, authentication support, database operations, and integrations, while the Vue single-page application delivers the customer-facing experience.

> **Project focus:** a unified salon service and shopping experience, supported by a structured backend and a component-based frontend.

## 🚀 Key Features

### 💇 Salon discovery
- Browse salon services and individual service details.
- Explore featured services and gallery images.
- View team members and team-member details.
- Access salon contact information through the contact page.

### 📅 Appointment booking
- Customer registration and login.
- Appointment booking workflow.
- Appointment status page.
- Appointment listing and management endpoints.
- Appointment cancellation and rescheduling endpoints for authenticated users.

### 🛍️ Online product store
- Browse product catalogue and product details.
- Product category and listing endpoints.
- Add items to the shopping cart.
- Update and remove cart items.
- Apply or remove promo codes.
- Proceed through checkout and view order status.

### 🧾 Orders and invoices
- View order history.
- Access order details.
- Invoice-related pages and API endpoints.
- Razorpay order-creation integration.

### 🔔 Customer account and notifications
- Registration and login.
- Forgot-password OTP request, verification, and reset endpoints.
- Customer profile endpoint.
- Customer notifications and mark-as-read functionality.

### 🛠️ Backend and administration foundation
- Laravel REST API.
- Laravel Sanctum authentication.
- Filament 3 package included in the backend dependencies.
- Database migrations for the application's data model.
- Controllers covering appointments, authentication, carts, contact, gallery, invoices, notifications, orders, payments, products, promo codes, services, and teams.

*The availability of each feature depends on application configuration, authentication, database records, permissions, and required external integrations.*

## 🧰 Technology Stack

| Layer | Technologies |
|---|---|
| Backend | PHP 8.1+, Laravel 10 |
| Frontend | Vue 3, Vite 5, Vue Router 4 |
| Database | MySQL |
| UI components | Ant Design Vue, Bootstrap 5, Bootstrap Icons, Heroicons |
| API communication | Axios |
| Authentication | Laravel Sanctum |
| Admin framework | Filament 3 |
| Payment integration | Razorpay PHP SDK |
| Realtime packages | Laravel Echo, Pusher, Laravel WebSockets package |
| PDF and documents | DomPDF, jsPDF, jsPDF-AutoTable |
| Charts | Apache ECharts |
| Media management | Spatie Laravel Media Library |

## 🏗️ Architecture

EDGE SALON uses a frontend–backend architecture. The Vue application communicates with Laravel through HTTP API requests, while Laravel handles application logic and database operations.

```text
┌────────────────────────────────────────────────┐
│                  Vue 3 + Vite                  │
│                                                │
│  Home • Services • Booking • Gallery • Team    │
│       Products • Cart • Checkout • Orders      │
└───────────────────────┬────────────────────────┘
                        │ HTTP / REST API
                        ▼
┌────────────────────────────────────────────────┐
│                   Laravel 10                   │
│                                                │
│  Authentication • Services • Appointments     │
│  Products • Cart • Orders • Payments           │
│       Invoices • Notifications • Gallery       │
└───────────────────────┬────────────────────────┘
                        │ Eloquent / SQL
                        ▼
┌────────────────────────────────────────────────┐
│                     MySQL                      │
│           Application and customer data        │
└────────────────────────────────────────────────┘

             External integrations
        Razorpay • SMTP • Pusher (optional)
```

## 📁 Project Structure

```text
Saloon-Project-main/
│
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
├── .gitignore
├── LICENSE
└── README.md
```

## 🧭 Application Pages

The Vue router defines customer-facing pages including:

| Area | Route |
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
| Login / Registration | `/login`, `/register` |
| Products | `/products` |
| Product details | `/products/:id` |
| Cart | `/cart` |
| Checkout | `/checkout/:cart_id` |
| Order status | `/order-status/:id` |
| Contact | `/contact` |
| Forgot password | `/forgot-password` |

Some routes require an authenticated customer session. The route definitions and authentication guard are maintained in `salon-frontend/src/router`.

## 🔌 Backend API

The API routes are defined in `salon-backend/routes/api.php`.

| Module | Example endpoints |
|---|---|
| Authentication | `POST /api/register`, `POST /api/login` |
| Password recovery | OTP request, verification, and reset endpoints |
| Services | `GET /api/services`, `GET /api/services/{id}` |
| Featured content | Featured services, gallery, teams, and products |
| Gallery and team | Gallery images, team members, team details |
| Products | `GET /api/products`, `GET /api/products/{id}` |
| Appointments | Store appointment, list, cancel, and reschedule |
| Cart | Read, add, update, remove, and count cart items |
| Orders | Create orders, list orders, and retrieve order details |
| Payments | `POST /api/create-razorpay-order` |
| Invoices | Invoice listing endpoints |
| Notifications | List notifications and mark them as read |
| Contact | `POST /api/contact` |

Several customer and commerce routes are protected by Laravel Sanctum. Refer to `salon-backend/routes/api.php` for the complete route definitions and HTTP methods.

## ⚙️ Getting Started

The following instructions describe a local Windows setup using PowerShell and MySQL. XAMPP can be used to run MySQL and provide PHP.

### Prerequisites

Install the following:

- PHP 8.1 or later
- Composer
- Node.js and npm
- MySQL (XAMPP is suitable for local development)
- Git

The project was tested in a local environment with PHP 8.2, Laravel 10.48, Composer 2.8, and Node.js/npm. Compatible versions may vary according to package requirements.

### 1. Clone the repository

```powershell
git clone https://github.com/AmanShetty6/Saloon-Project-main.git
cd Saloon-Project-main
```

### 2. Install backend dependencies

```powershell
cd salon-backend
composer install
```

Create your local environment file:

```powershell
Copy-Item .env.example .env
```

Generate the Laravel application key:

```powershell
php artisan key:generate
```

### 3. Configure the database

Start MySQL from XAMPP or your local MySQL service.

Create a database named `saloon` using phpMyAdmin or the MySQL command line. Then configure `salon-backend/.env` with your own local database settings.

Example for a default local XAMPP setup:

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

The example assumes a local MySQL root account without a password. Change the values if your local MySQL configuration is different.

### 4. Run database migrations

From the `salon-backend` directory:

```powershell
php artisan migrate
```

This creates the tables defined by the migration files.

The current `DatabaseSeeder.php` contains no active sample-data insertion statements. A newly created database may therefore be empty until records are added through the application's available workflows or administrative tools.

> **Important:** Avoid `php artisan migrate:fresh` if the database contains data you need. It drops existing tables before rebuilding them.

### 5. Start the Laravel backend

```powershell
php artisan serve
```

The backend is normally available at:

```text
http://127.0.0.1:8000
```

Keep this terminal window open.

### 6. Install and start the Vue frontend

Open a second PowerShell window and navigate to the frontend:

```powershell
cd path\to\Saloon-Project-main\salon-frontend
npm install
npm run dev
```

Vite prints the frontend development URL in the terminal, commonly:

```text
http://localhost:5173
```

Keep this terminal window open as well.

### 7. Configure optional integrations

Configure the integrations you intend to use in the backend `.env` file:

- **SMTP:** email delivery and OTP workflows.
- **Razorpay:** payment processing.
- **Pusher / broadcasting:** realtime features, if enabled.
- **Redis:** only if required by your local configuration.

Use test credentials during development. Never commit real credentials or private keys.

## 🛠️ Admin Access

The backend dependencies include Filament 3. If the Filament panel is enabled and configured, an administrator account can be created with:

```powershell
php artisan make:filament-user
```

Follow the prompts to enter the administrator's name, email, and password. The default Filament panel path is commonly `/admin`, but confirm the panel configuration in the project before relying on that URL.

Creating a Filament user does not automatically configure every application role or permission. Follow the authorization rules configured in the project.

## 🔐 Security Notes

- Keep `.env` files private and out of version control.
- Use `.env.example` only as a template with placeholder values.
- Never publish application keys, database passwords, SMTP passwords, Razorpay secrets, or Pusher credentials.
- Use test payment credentials during local development.
- Set `APP_DEBUG=false` in production.
- Configure HTTPS, secure cookies, trusted domains, and production database credentials before deployment.
- Review authentication, authorization, validation, and access-control rules before making the application publicly available.
- Use fictional data in screenshots and demonstrations; do not expose customer personal information.

## 🖼️ Screenshots

Add screenshots from the running application to help visitors understand the customer experience.

Suggested screenshot structure:

```text
docs/
└── screenshots/
    ├── home.png
    ├── services.png
    ├── booking.png
    ├── gallery.png
    ├── products.png
    ├── cart-checkout.png
    └── admin-panel.png
```

Replace these suggested filenames with real screenshots before embedding them in this section.

## 🧪 Development Notes

- Backend dependencies are managed with Composer.
- Frontend dependencies are managed with npm.
- API routes are maintained in `salon-backend/routes`.
- Frontend navigation is maintained in `salon-frontend/src/router`.
- Database schema changes are maintained in `salon-backend/database/migrations`.
- Do not commit `node_modules`, `vendor`, build output, local environment files, or secrets.

## 🤝 Contributing

Suggestions and contributions are welcome.

1. Fork the repository.
2. Create a feature branch.
3. Make and test your changes.
4. Submit a pull request with a clear description.

## 📄 License

This project is distributed under the MIT License. See the [`LICENSE`](LICENSE) file for details.

---

<div align="center">

**EDGE SALON**

*Discover services. Book with ease. Shop in one place.*

</div>
