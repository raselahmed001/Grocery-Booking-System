# Grocery Booking System

Small Laravel app for a take-home assignment. Admins keep the grocery catalogue and stock up to date. Customers log in, pick several items, place one order, and can look back at their own history.

Stack is PHP / Laravel 13 / MySQL. The shop UI is Blade + jQuery AJAX (no React/Vue). APIs are JWT-protected.

## What you need

- PHP 8.3+
- Composer 2
- MySQL 8
- Git

Node is not required for the frontend. jQuery is loaded from a CDN.

## Setup

```bash
git clone <repo-url> grocery-booking-system
cd grocery-booking-system
composer install
```

Copy `.env.example` to `.env` (`copy` on Windows, `cp` on Linux/macOS), then point it at MySQL:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=grocery_booking
DB_USERNAME=root
DB_PASSWORD=
```

Create the database if it is not there yet:

```sql
CREATE DATABASE grocery_booking CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
```

Then:

```bash
php artisan key:generate
php artisan jwt:secret
php artisan migrate
php artisan db:seed
php artisan serve
```

App runs at http://127.0.0.1:8000

```bash
php artisan test
```

## Demo logins

| | Email | Password |
| --- | --- | --- |
| Admin | admin@example.com | password |
| Customer | user@example.com | password |

Use the customer account in the browser shop. Admin work is through the REST API (Postman, Insomnia, curl, whatever you like).

## Auth

APIs use JWT. I went with `php-open-source-saver/jwt-auth` instead of `tymon/jwt-auth` because the original package is stale and this fork actually supports Laravel 13. Same idea: `api` guard, `jwt` driver, `Authorization: Bearer <token>`.

`auth:api` sits on the route. After that, `role:admin` or `role:user` decides who gets in. Controllers do not inspect `$user->role` themselves.

| Method | URL | Auth | Role | |
| --- | --- | --- | --- | --- |
| POST | `/api/auth/register` | no | — | new customer account |
| POST | `/api/auth/login` | no | — | returns the token |
| POST | `/api/auth/logout` | JWT | any | kills the current token |
| POST | `/api/auth/refresh` | JWT | any | new token |
| GET | `/api/auth/me` | JWT | any | who am I |

Register:

```json
{
  "name": "Amina Rahman",
  "email": "amina@example.com",
  "password": "password123",
  "password_confirmation": "password123"
}
```

Login:

```json
{
  "email": "user@example.com",
  "password": "password"
}
```

Login/register response looks like this:

```json
{
  "success": true,
  "message": "Login successful.",
  "data": {
    "user": {
      "id": 2,
      "name": "Demo User",
      "email": "user@example.com",
      "roles": ["user"]
    },
    "token": "<jwt>",
    "token_type": "bearer",
    "expires_in": 3600
  }
}
```

## API

Everything below needs a Bearer token. Responses always have `success` + `message`. Payload sits in `data`. Validation errors are `422` with an `errors` object. No token → `401`. Wrong role → `403`. Missing row → `404`. DB blow-ups are logged and come back as a generic `500` so nothing internal leaks out.

### Admin catalogue

`auth:api` + `role:admin`

| Method | URL | |
| --- | --- | --- |
| GET | `/api/admin/grocery-items` | paginated list |
| POST | `/api/admin/grocery-items` | create |
| GET | `/api/admin/grocery-items/{id}` | one item |
| PUT / PATCH | `/api/admin/grocery-items/{id}` | name, price, description, stock |
| DELETE | `/api/admin/grocery-items/{id}` | soft delete |

```json
{
  "name": "Miniket Rice",
  "description": "Premium aromatic rice",
  "price": 78.00,
  "stock_quantity": 40,
  "unit": "kg"
}
```

### Customer catalogue

`auth:api` + `role:user`

| Method | URL | |
| --- | --- | --- |
| GET | `/api/grocery-items` | items with id, name, price, stock, description |
| GET | `/api/grocery-items/{id}` | one item (shop uses this for live stock checks) |

### Orders

Same middleware. History is always scoped to the logged-in user, so user A cannot pull user B's orders.

| Method | URL | |
| --- | --- | --- |
| GET | `/api/orders` | my orders |
| POST | `/api/orders` | place an order (several items in one go) |
| GET | `/api/orders/{id}` | one of mine |

```json
{
  "items": [
    { "grocery_item_id": 1, "quantity": 2 },
    { "grocery_item_id": 3, "quantity": 1 },
    { "grocery_item_id": 5, "quantity": 4 }
  ]
}
```

A customer hitting `/api/admin/...` gets 403. An admin hitting `/api/orders` also gets 403. That split lives on the routes, not inside the controller methods.

## How the code is split

Request hits JWT, then the role middleware, then a Form Request, then a thin controller. Controllers call services. Services talk to repository interfaces. The Eloquent classes behind those interfaces are wired in `app/Providers/RepositoryServiceProvider.php`.

```
app/Repositories/Interfaces   contracts
app/Repositories/Eloquent     MySQL/Eloquent implementations
app/Services                  auth, groceries, orders
```

Bindings are the usual Laravel `bind()` calls, e.g. `GroceryItemRepositoryInterface` → `GroceryItemRepository`. Services type-hint the interface so they are not glued to Eloquent.

- `AuthService` — register / login / logout / refresh / me
- `GroceryItemService` — admin CRUD + the customer list
- `OrderService` — totals, stock checks, the transaction that actually places the order

`RoleMiddleware` is aliased as `role` in `bootstrap/app.php`. `User::hasRole()` is what the middleware uses.

## Stock under concurrent orders

This was the bit I did not want to get wrong. Two people ordering the last 5kg of rice at the same time should not both succeed.

`OrderService::placeOrder()` wraps the whole thing in `DB::transaction` (3 retries if MySQL deadlocks):

1. Lock the grocery rows with `SELECT ... FOR UPDATE` (ids sorted so two transactions grab locks in the same order)
2. Re-read stock from those locked rows. The number the browser showed is ignored.
3. If any line asks for more than we have, throw `InsufficientStockException`, roll back, return 422
4. Insert the order + order items (unit price is copied onto the line so later price edits do not rewrite history)
5. Decrement stock
6. Commit

The second request waits on the row lock, then sees whatever is left. Stock cannot go below zero.

## Frontend

Blade pages, jQuery, AJAX. No SPA framework.

| | Route |
| --- | --- |
| Home | `/` |
| Login | `/login` |
| Register | `/register` |
| Shop | `/shop` |
| Order history | `/orders` |

Shop does not full-reload when you add items, change qty (live stock check), or place the order. Login and register are AJAX too. Token lives in `localStorage` and goes out as `Authorization: Bearer ...`.

Header has **EN** / **বাং**. Strings come from `lang/en/messages.php` and `lang/bn/messages.php`, locale is stored in the session (`/locale/en`, `/locale/bn`).

## Why it looks like this

I kept the HTTP API and the Blade shop on the same endpoints so you can click through the UI or hit Postman without two different backends.

Repository + service is a bit of ceremony for an app this size, but the assignment asked for it and it does keep stock logic out of controllers. Controllers mostly validate and return JSON.

Roles are middleware on purpose. If I forget a check, it is a missing `role:...` on the route, not a missing `if` in one of five methods.

Grocery items are soft-deleted so old order lines still resolve. Order lines keep their own `unit_price` / `subtotal` for the same reason.

## Tables

```
users          has many orders, belongs to many roles
roles          belongs to many users
grocery_items  name, description, price, stock_quantity, unit
orders         belongs to user, has many order_items
order_items    belongs to order + grocery_item
```

## License

MIT
