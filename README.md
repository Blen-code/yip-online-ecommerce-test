# YIP Online — E-Commerce Assignment, Built by Blencode - Blessing Paul

A full-featured e-commerce web application built with **Laravel 11+**, **Blade**, **MySQL**, and **Paystack** payments, developed as a job interview assignment for YIP. Built within 24 hours.

---

## Features

- Product listing & detail pages with search, category filtering, and sorting
- Shopping cart (session-based) with quantity update and clear functionality
- Checkout with Paystack payment gateway integration
- User registration & login (Laravel Auth / Breeze)
- Admin dashboard — manage products, orders, and users
- Admin middleware for route protection
- Mobile-responsive design (Bootstrap 5 + custom CSS)
- RESTful routes & MVC architecture

---

## Tech Stack

| Layer       | Technology                              |
|-------------|-----------------------------------------|
| Framework   | Laravel 11+                              |
| Templating  | Blade                                   |
| Database    | MySQL (via phpMyAdmin)                  |
| Payment     | Paystack                                |
| Frontend    | Bootstrap 5, Vanilla JS, Bootstrap Icons |
| Auth        | Laravel Breeze                          |
| Fonts       | Google Fonts (Syne)                     |

---

## Project Structure

```
YipEcommerce/
├── app/
│   └── Http/
│       ├── Controllers/
│       │   ├── Admin/
│       │   │   ├── DashboardController.php
│       │   │   ├── OrderController.php
│       │   │   ├── ProductController.php
│       │   │   └── UserController.php
│       │   ├── Auth/
│       │   │   ├── LoginController.php
│       │   │   └── RegisterController.php
│       │   ├── CartController.php
│       │   ├── CheckoutController.php
│       │   ├── Controller.php
│       │   └── ProductController.php
│       └── Middleware/
│           └── AdminMiddleware.php
│   └── Models/
│       ├── Order.php
│       ├── OrderItem.php
│       ├── Product.php
│       └── User.php
├── bootstrap/
├── config/
├── database/
│   ├── migrations/
│   └── seeders/
├── public/
├── resources/
│   └── views/
│       ├── admin/
│       │   ├── orders/
│       │   │   ├── index.blade.php
│       │   │   └── show.blade.php
│       │   ├── products/
│       │   │   ├── create.blade.php
│       │   │   ├── edit.blade.php
│       │   │   └── index.blade.php
│       │   ├── users/
│       │   │   └── index.blade.php
│       │   ├── admin.blade.php
│       │   └── dashboard.blade.php
│       ├── auth/
│       │   ├── login.blade.php
│       │   └── register.blade.php
│       ├── cart/
│       │   └── index.blade.php
│       ├── checkout/
│       │   ├── index.blade.php
│       │   ├── my-orders.blade.php
│       │   ├── order-detail.blade.php
│       │   └── success.blade.php
│       ├── layouts/
│       │   ├── admin.blade.php
│       │   └── app.blade.php
│       ├── orders/
│       │   ├── my-orders.blade.php
│       │   └── order-detail.blade.php
│       └── products/
│           ├── index.blade.php
│           └── show.blade.php
├── routes/
│   └── web.php
├── .env.example
├── composer.json
└── package.json
```

---

## Routes Overview

| Method   | URI                              | Controller                             | Name                    |
|----------|----------------------------------|----------------------------------------|-------------------------|
| GET      | `/`                              | ProductController@index                | home                    |
| GET      | `/products`                      | ProductController@index                | products.index          |
| GET      | `/products/{product}`            | ProductController@show                 | products.show           |
| GET      | `/login`                         | LoginController@showLoginForm          | login                   |
| POST     | `/login`                         | LoginController@login                  | —                       |
| POST     | `/logout`                        | LoginController@logout                 | logout                  |
| GET      | `/register`                      | RegisterController@showRegistrationForm| register                |
| POST     | `/register`                      | RegisterController@register            | —                       |
| GET      | `/cart`                          | CartController@index                   | cart.index              |
| POST     | `/cart/add/{product}`            | CartController@add                     | cart.add                |
| PATCH    | `/cart/update/{productId}`       | CartController@update                  | cart.update             |
| DELETE   | `/cart/remove/{productId}`       | CartController@remove                  | cart.remove             |
| DELETE   | `/cart/clear`                    | CartController@clear                   | cart.clear              |
| GET      | `/checkout`                      | CheckoutController@index               | checkout.index          |
| POST     | `/checkout/initiate`             | CheckoutController@initiate            | checkout.initiate       |
| GET      | `/checkout/callback`             | CheckoutController@callback            | checkout.callback       |
| GET      | `/checkout/success/{order}`      | CheckoutController@success             | checkout.success        |
| GET      | `/my-orders`                     | CheckoutController@myOrders            | orders.index            |
| GET      | `/my-orders/{order}`             | CheckoutController@orderDetail         | orders.show             |
| GET      | `/admin`                         | Admin\DashboardController@index        | admin.dashboard         |
| Resource | `/admin/products`                | Admin\ProductController                | admin.products.*        |
| GET      | `/admin/orders`                  | Admin\OrderController@index            | admin.orders.index      |
| GET      | `/admin/orders/{order}`          | Admin\OrderController@show             | admin.orders.show       |
| PATCH    | `/admin/orders/{order}/status`   | Admin\OrderController@updateStatus     | admin.orders.updateStatus |
| GET      | `/admin/users`                   | Admin\UserController@index             | admin.users.index       |
| DELETE   | `/admin/users/{user}`            | Admin\UserController@destroy           | admin.users.destroy     |

> Checkout and order routes are protected by the `auth` middleware. All `/admin/*` routes require both `auth` and `admin` middleware.

---

## Local Setup

### Requirements

- PHP 8.1+
- Composer
- MySQL + phpMyAdmin (XAMPP / Laragon / WAMP)
- Node.js & npm

### Installation

```bash
# 1. Clone the repository
git clone https://github.com/Blen-code/yip-online-ecommerce-test.git
cd yip-online

# 2. Install PHP dependencies
composer install

# 3. Install JS dependencies and build assets
npm install && npm run build

# 4. Copy the environment file
cp .env.example .env # use copy .env.example .env if window os

# 5. Generate application key
php artisan key:generate
```

### Environment Configuration

Open `.env` and update the following sections:

**Database**
```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=shop_laravel
DB_USERNAME=root
DB_PASSWORD=
```

**Paystack**
```env
PAYSTACK_PUBLIC_KEY=pk_test_xxxxxxxxxx
PAYSTACK_SECRET_KEY=sk_test_xxxxxxxxxx
PAYSTACK_PAYMENT_URL=https://api.paystack.co
```

### Database Setup

```bash
# Run migrations and seed the database
php artisan migrate --seed
```

### Start the Development Server

```bash
php artisan serve
```

Visit [http://localhost:8000](http://localhost:8000) in your browser.

---

## Admin Access

After seeding, an admin account is created by default. You can log in at `/login` and access the admin dashboard at `/admin`. To promote a user to admin manually, set `is_admin = 1` in the `users` table.

---

## Payment (Paystack)

This app uses [Paystack](https://paystack.com) for payment processing. The checkout flow:

1. User proceeds to checkout → clicks **Pay Now**
2. App calls `checkout/initiate` → generates a Paystack payment link
3. User is redirected to Paystack's hosted page to complete payment
4. Paystack redirects back to `checkout/callback` with a reference
5. App verifies the transaction and creates the order on success
6. User is shown the order confirmation at `checkout/success/{order}`

Use Paystack's test card details during development:
- **Card:** `4084 0840 8408 4081`
- **Expiry:** any future date
- **CVV:** `408`
- **PIN:** `0000`
- **OTP:** `123456`

---

Visit Live Test URL: https://yip-online-ecommerce-test-production.up.railway.app/

## License

This project was built as a job interview assignment for **YIP**. All rights reserved.
