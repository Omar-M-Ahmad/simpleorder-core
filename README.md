# SimpleOrder
### A Minimal Product Ordering System

SimpleOrder is a clean and minimal Laravel-based product ordering system designed for businesses that want to showcase products and receive customer orders without the complexity of full e-commerce platforms or payment gateways.

---

## What Problem Does SimpleOrder Solve?

Many small businesses rely on WhatsApp, Instagram, or manual messages to receive orders.
This often leads to lost requests, unorganized orders, and an unprofessional customer experience.

SimpleOrder provides a focused solution:
- Professional product display
- Simple order submission
- Centralized admin dashboard

No payments. No complexity. Just orders.

---

## Key Features

- Clean and modern product showcase
- Category-based product organization
- Session-based cart system
- Simple checkout (no account required)
- Admin dashboard to manage products, categories, and orders
- Order status management
- Responsive UI (Tailwind CSS)
- Built with scalability in mind

---

## Who Is This For?

SimpleOrder is ideal for:
- Small businesses and local brands
- Fashion and handmade product sellers
- Freelancers and agencies
- Developers looking for a clean Laravel base system

If you don’t need payments, this system is exactly what you want.

---

## Tech Stack

- Laravel
- Blade + Tailwind CSS
- Alpine.js
- MySQL
- Laravel Breeze (Authentication)

---

## Requirements

- PHP 8.1+
- Composer
- MySQL / MariaDB
- Node.js & NPM

---

## Installation Guide

1. Clone the repository
```bash
git clone <repository-url>
cd simpleorder
```

2. Install dependencies
```bash
composer install
npm install && npm run build
```

3. Environment setup
```bash
cp .env.example .env
php artisan key:generate
```

4. Configure database credentials in `.env`

5. Run migrations and seeders
```bash
php artisan migrate --seed
```

6. Serve the application
```bash
php artisan serve
```
---

## Admin Panel
Access the admin dashboard at:

```
/admin
```
Default admin credentials are provided via database seeders.

---

## Demo Data

The project includes demo data:

- Sample categories
- Sample products
- Sample orders

This allows immediate preview after installation.

---

## Scalability

SimpleOrder is built to scale:

- Add payment gateways later
- Convert frontend to Vue or React
- Multi-language support
- Public API for mobile apps

The core architecture does not need rewriting.

---

## License

Single-use license.
One license allows usage for one project only.
Redistribution or resale of the source code is not allowed.

---

## Support

Support includes installation help and bug fixes related to the original codebase.
Customization is handled separately.

---