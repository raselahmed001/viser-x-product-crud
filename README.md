# Product CRUD

A small product management app built for the VISER X practical assessment.

- **backend**: Laravel 13 REST API with JWT authentication and a queued email job
- **frontend**: Vue 3 + TypeScript + Tailwind + shadcn-vue single page app

## Features

- Product CRUD (`name`, `description`, `price`, `category_id`) with a paginated list
- Category CRUD
- JWT authentication (register, login, me, logout)
- A queued job sends an email whenever a product is created or updated
- Frontend: login and logout, product list with category name, create, update and delete products, manage categories

## Requirements

| Tool | Version |
| --- | --- |
| PHP | 8.3 or newer, with the `sodium`, `openssl`, `mbstring`, `pdo_mysql` extensions enabled |
| Composer | 2.x |
| MySQL | 8.x |
| Node.js | 20.19+ or 22.12+ |

## Run it locally

### 1. Backend

```bash
cd backend
composer install
cp .env.example .env        # on Windows: copy .env.example .env
php artisan key:generate
php artisan jwt:secret --force
```

Create an empty database. The default name in `.env` is `viser_x_products`:

```bash
mysql -u root -e "CREATE DATABASE viser_x_products"
```

If your MySQL user or password is different, change `DB_USERNAME` and `DB_PASSWORD` in `backend/.env`.

Create the tables and the demo data:

```bash
php artisan migrate --seed
```

Start the API:

```bash
php artisan serve
```

The API now runs at `http://127.0.0.1:8000/api`.

### 2. Queue worker

Product emails are sent by a queued job, so a worker has to be running. Open a second terminal:

```bash
cd backend
php artisan queue:work
```

### 3. Frontend

Open a third terminal:

```bash
cd frontend
npm install
cp .env.example .env        # on Windows: copy .env.example .env
npm run dev
```

Open `http://localhost:5173`.

### Demo login

The seeder creates one user:

| Email | Password |
| --- | --- |
| `admin@example.com` | `password` |

It also creates 3 categories (Electronics, Books, Groceries) and 7 products.

## How to see the emails

The mail driver is `log`, so no SMTP server is needed. Emails are written to `backend/storage/logs/laravel.log`.

1. Keep `php artisan queue:work` running.
2. Create or update a product in the app.
3. Open `backend/storage/logs/laravel.log` and search for `Subject:`.

```
To: admin@example.com
Subject: Product created: Doc Phone
```

The email goes to the user who is logged in. To send real emails, set the `MAIL_*` values in `backend/.env` to your SMTP server.

## API

Base URL: `http://127.0.0.1:8000/api`

Every request must send `Accept: application/json`. All endpoints except `register` and `login` also need the token:

```
Authorization: Bearer <access_token>
```

The token is valid for 60 minutes (`expires_in` is in seconds).

| Method | Endpoint | Description |
| --- | --- | --- |
| POST | `/register` | Create a user and get a token |
| POST | `/login` | Get a token |
| GET | `/me` | Current user |
| POST | `/logout` | Invalidate the token |
| GET | `/categories` | List all categories |
| POST | `/categories` | Create a category |
| GET | `/categories/{id}` | Show a category |
| PUT | `/categories/{id}` | Update a category |
| DELETE | `/categories/{id}` | Delete a category |
| GET | `/products?page=1` | List products, 5 per page |
| POST | `/products` | Create a product |
| GET | `/products/{id}` | Show a product |
| PUT | `/products/{id}` | Update a product |
| DELETE | `/products/{id}` | Delete a product |

### Authentication

#### Register

`POST /register`

```json
{
  "name": "Doc User",
  "email": "doc@example.com",
  "password": "secret123",
  "password_confirmation": "secret123"
}
```

`201 Created`

```json
{
  "access_token": "eyJ0eXAiOiJKV1QiLCJhbGciOiJIUzI1NiJ9...",
  "token_type": "bearer",
  "expires_in": 3600,
  "user": {
    "name": "Doc User",
    "email": "doc@example.com",
    "updated_at": "2026-12-25T15:09:24.000000Z",
    "created_at": "2026-12-25T15:09:24.000000Z",
    "id": 2
  }
}
```

#### Login

`POST /login`

```json
{
  "email": "admin@example.com",
  "password": "password"
}
```

`200 OK` (same shape as register)

```json
{
  "access_token": "eyJ0eXAiOiJKV1QiLCJhbGciOiJIUzI1NiJ9...",
  "token_type": "bearer",
  "expires_in": 3600,
  "user": {
    "id": 1,
    "name": "Admin",
    "email": "admin@example.com",
    "email_verified_at": null,
    "created_at": "2026-12-25T14:05:26.000000Z",
    "updated_at": "2026-12-25T14:05:26.000000Z"
  }
}
```

Wrong email or password: `401 Unauthorized`

```json
{ "message": "Invalid email or password" }
```

#### Current user

`GET /me`

`200 OK`

```json
{
  "id": 1,
  "name": "Admin",
  "email": "admin@example.com",
  "email_verified_at": null,
  "created_at": "2026-12-25T14:05:26.000000Z",
  "updated_at": "2026-12-25T14:05:26.000000Z"
}
```

Missing, expired or logged-out token: `401 Unauthorized`

```json
{ "message": "Unauthenticated." }
```

#### Logout

`POST /logout`

`200 OK`

```json
{ "message": "Logged out successfully" }
```

The token is blacklisted, so it cannot be used again.

### Categories

#### List

`GET /categories`

`200 OK`

```json
[
  {
    "id": 2,
    "name": "Books",
    "created_at": "2026-12-25T14:05:27.000000Z",
    "updated_at": "2026-12-25T14:05:27.000000Z"
  }
]
```

#### Create

`POST /categories`

```json
{ "name": "Toys" }
```

`201 Created`

```json
{
  "name": "Toys",
  "updated_at": "2026-12-25T15:09:28.000000Z",
  "created_at": "2026-12-25T15:09:28.000000Z",
  "id": 9
}
```

A name that is empty or already used: `422 Unprocessable Content`

```json
{
  "message": "The name has already been taken.",
  "errors": {
    "name": ["The name has already been taken."]
  }
}
```

#### Show

`GET /categories/{id}` returns the same object as in the list.

#### Update

`PUT /categories/{id}`

```json
{ "name": "Toys and Games" }
```

`200 OK`

```json
{
  "id": 9,
  "name": "Toys and Games",
  "created_at": "2026-12-25T15:09:28.000000Z",
  "updated_at": "2026-12-25T15:09:31.000000Z"
}
```

#### Delete

`DELETE /categories/{id}`

`200 OK`

```json
{ "message": "Category deleted" }
```

A category that still has products cannot be deleted: `409 Conflict`

```json
{ "message": "This category has products, so it cannot be deleted" }
```

### Products

#### List

`GET /products?page=1`

Newest first, 5 per page. Each product includes its category.

`200 OK`

```json
{
  "current_page": 1,
  "data": [
    {
      "id": 7,
      "name": "Olive Oil 1L",
      "description": "Extra virgin olive oil",
      "price": "9.90",
      "category_id": 3,
      "created_at": "2026-12-25T14:05:27.000000Z",
      "updated_at": "2026-12-25T14:05:27.000000Z",
      "category": {
        "id": 3,
        "name": "Groceries",
        "created_at": "2026-12-25T14:05:27.000000Z",
        "updated_at": "2026-12-25T14:05:27.000000Z"
      }
    }
  ],
  "first_page_url": "http://127.0.0.1:8000/api/products?page=1",
  "from": 1,
  "last_page": 2,
  "last_page_url": "http://127.0.0.1:8000/api/products?page=2",
  "next_page_url": "http://127.0.0.1:8000/api/products?page=2",
  "path": "http://127.0.0.1:8000/api/products",
  "per_page": 5,
  "prev_page_url": null,
  "to": 5,
  "total": 7
}
```

The `data` array holds up to 5 products. It is shortened to one here. The `links` array that Laravel also returns is left out as well.

#### Create

`POST /products`

```json
{
  "name": "Doc Phone",
  "description": "Email test product",
  "price": 199.5,
  "category_id": 1
}
```

| Field | Rules |
| --- | --- |
| `name` | required, string, max 255 |
| `description` | optional, string |
| `price` | required, number, 0 or more |
| `category_id` | required, must be an existing category |

`201 Created`

```json
{
  "name": "Doc Phone",
  "description": "Email test product",
  "price": 199.5,
  "category_id": 1,
  "updated_at": "2026-12-25T15:09:31.000000Z",
  "created_at": "2026-12-25T15:09:31.000000Z",
  "id": 19,
  "category": {
    "id": 1,
    "name": "Electronics",
    "created_at": "2026-12-25T14:05:26.000000Z",
    "updated_at": "2026-12-25T14:05:26.000000Z"
  }
}
```

Invalid data: `422 Unprocessable Content`

```json
{
  "message": "The name field is required. (and 2 more errors)",
  "errors": {
    "name": ["The name field is required."],
    "price": ["The price field must be at least 0."],
    "category_id": ["The selected category id is invalid."]
  }
}
```

A successful create queues an email job.

#### Show

`GET /products/{id}` returns one product with its category, in the same shape as an item of the list.

#### Update

`PUT /products/{id}` takes the same body and rules as create.

```json
{
  "name": "Doc Phone X",
  "description": "Updated",
  "price": 250,
  "category_id": 1
}
```

`200 OK` returns the updated product with its category. A successful update queues an email job.

#### Delete

`DELETE /products/{id}`

`200 OK`

```json
{ "message": "Product deleted" }
```

A product or category id that does not exist returns `404 Not Found`.

### Quick test with curl

```bash
TOKEN=$(curl -s -X POST http://127.0.0.1:8000/api/login \
  -H "Accept: application/json" -H "Content-Type: application/json" \
  -d '{"email":"admin@example.com","password":"password"}' | php -r 'echo json_decode(stream_get_contents(STDIN))->access_token;')

curl -s http://127.0.0.1:8000/api/products \
  -H "Accept: application/json" -H "Authorization: Bearer $TOKEN"
```

## Project notes

- **JWT:** uses the `tymon/jwt-auth` package. The API is stateless, so the frontend stores the token and sends it in the `Authorization` header. Laravel's own docs cover Sanctum and Passport, not plain JWT.
- **Queue:** the `database` queue driver, so no extra service such as Redis is needed.
- **Validation:** product rules live in a Form Request (`ProductRequest`), the others are validated in their controllers.
- **N+1 queries:** product lists load the category with `with('category')`. Lazy loading is blocked outside production, so a missing `with()` fails loudly while developing.
- **Debugbar:** `barryvdh/laravel-debugbar` is a dev dependency only.

## Troubleshooting

- **`ext-sodium` is missing during `composer install`:** enable `extension=sodium` in your `php.ini`.
- **Port 8000 is busy:** run `php artisan serve --port=8001` and set `VITE_API_URL=http://127.0.0.1:8001/api` in `frontend/.env`, then restart `npm run dev`.
- **Login shows "Cannot reach the server":** the backend is not running, or `VITE_API_URL` points to the wrong address. Vite only reads `.env` when it starts.
- **No emails in the log:** the queue worker is not running.
