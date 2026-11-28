# 🚗 CarRental: Car Rental Management System

A full-stack car rental web app built with **Laravel 10**, **MySQL**, **Blade** and **Tailwind CSS**.
Customers browse the fleet, search and book cars online. Admins manage vehicles, categories and bookings from a dashboard and approve, reject or complete rentals.

<!--
  Screenshots: add images to docs/screenshots/ and uncomment the table below.

| Home | Car details | Booking |
|---|---|---|
| ![Home](docs/screenshots/home.png) | ![Car details](docs/screenshots/car-details.png) | ![Booking](docs/screenshots/booking.png) |

| Admin dashboard | Manage bookings | Add car |
|---|---|---|
| ![Dashboard](docs/screenshots/admin-dashboard.png) | ![Bookings](docs/screenshots/admin-bookings.png) | ![Add car](docs/screenshots/admin-add-car.png) |
-->

---

## ✨ Features

### For customers
- **Browse without an account:** the catalog and car details pages are public.
- **Search and filter:** search by brand, model, color or category, and filter by category.
- **Sign in to book:** clicking *Rent* sends guests to sign in or create an account, then back to that car's checkout.
- **Booking form with validation:** the return date must be after the pick-up date (checked in the browser and on the server), with a live price summary (e.g. *3 days × $75.00 = $225.00*).

### For admins
- **Dashboard** with fleet, booking and category totals and recent bookings.
- **Vehicle management:** add, edit and delete cars, including daily rate, specs and photo upload.
- **Category management:** group vehicles (SUV, Sedan, Sports, Luxury…).
- **Booking workflow:** approve, reject or complete rental requests. Approving marks the car as rented, and completing makes it available again.
- **Walk-in rentals:** staff can create a booking for a phone or walk-in customer.

### Security
- **Role-based access:** `/admin` pages and actions require the `admin` role (`AdminMiddleware`). Customers get a 403.
- **Authentication with Laravel Breeze:** registration, login and password reset.
- **Server-side validation** on every form, plus CSRF protection.

---

## 🛠️ Tech Stack

| Layer | Technology |
|---|---|
| Backend | Laravel 10 (PHP 8.1+) |
| Database | MySQL |
| Auth | Laravel Breeze |
| Frontend | Blade, Tailwind CSS, Vite |
| Dates | Carbon |

---

## 🚀 Getting Started

### Prerequisites
- PHP 8.1 or newer, and [Composer](https://getcomposer.org/)
- Node.js and npm
- MySQL (XAMPP, MAMP or a standalone install)

### Installation

```bash
# 1. Clone the repository
git clone https://github.com/dylan02-ux/car-rental-system.git
cd car-rental-system

# 2. Install dependencies
composer install
npm install

# 3. Create your environment file and app key
cp .env.example .env
php artisan key:generate
```

**4. Create the database.** Create an empty MySQL database named `laravel_car_rental` (or another name) and check the `DB_*` values in `.env`:

```env
DB_DATABASE=laravel_car_rental
DB_USERNAME=root
DB_PASSWORD=
```

> On macOS with XAMPP you may also need `DB_SOCKET=/Applications/XAMPP/xamppfiles/var/mysql/mysql.sock`.

```bash
# 5. Create the tables and load the demo data
php artisan migrate --seed

# 6. Make uploaded car photos publicly accessible
php artisan storage:link

# 7. Build the CSS/JS assets
npm run build

# 8. Start the app
php artisan serve
```

Open **http://127.0.0.1:8000**.

> While working on the styling, run `npm run dev` in a second terminal so changes appear without rebuilding.

---

## 🔑 Demo Accounts

The seeder creates these accounts. The password for all of them is **`1234`**.

| Role | Email |
|---|---|
| Admin | `admin@carrental.com` |
| Customer | `sarah@example.com` |

Six more demo customers and 13 bookings with mixed statuses (pending, approved, rejected and completed) are also seeded. Their dates are relative to the day you run the seeder, so the dashboard always looks current.

To reset the demo data at any time:

```bash
php artisan migrate:fresh --seed
```

> All demo people, emails and phone numbers are fictional.

---

## 📁 Project Structure (highlights)

```
app/Http/Controllers/
├── HomeController.php            # Catalog, search, car details
├── Customer/BookingController.php # Checkout and booking requests
└── Admin/                        # Dashboard, cars, categories, bookings
app/Http/Middleware/AdminMiddleware.php
database/seeders/DatabaseSeeder.php # Demo users, cars and bookings
resources/views/
├── home.blade.php                # Public catalog
├── cars/show.blade.php           # Car details
├── customer/bookings/create.blade.php
├── admin/                        # Admin pages
└── components/status-badge.blade.php
routes/web.php
```

---

## 📸 Image Credits

The Ford Explorer photo is by Mr.choppers, licensed under CC BY-SA 3.0, via Wikimedia Commons. See [IMAGE_CREDITS.md](IMAGE_CREDITS.md).
