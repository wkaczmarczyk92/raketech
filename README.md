# RakeTech - Countries & Flags App

A small Laravel 12 + Vue 3 application that displays all countries with their flags.

## Tech Stack

- Backend: Laravel 12 (PHP 8.3, Nginx)
- Frontend: Vue 3 + Vite + Tailwind CSS
- Authentication: Auth0
- Cache: Redis (used for countries list caching)
- Runtime: Docker Compose

## Features

- Auth0 login/logout flow
- Protected page: `/countries-flags`
- Countries fetched from [RestCountries API](https://restcountries.com/)
- Clean backend abstraction for external API provider
- Redis cache for countries list (`countries.flags.all`, 12h TTL)

## Prerequisites

- Docker + Docker Compose
- Auth0 account

## 1. Clone and configure environment

```bash
git clone https://github.com/wkaczmarczyk92/raketech.git
cd raketech
cp .env.example .env
```

## 2. Configure Auth0

Create a **Regular Web Application** in Auth0 and set:

- Allowed Callback URLs: `http://localhost/callback`
- Allowed Logout URLs: `http://localhost`
- Allowed Web Origins: `http://localhost`

Create a **custom API** in Auth0 (do not use Management API `/api/v2/`) and set:

- Signing Algorithm: `RS256`
- Identifier: e.g. `https://raketech-api`

Then fill `.env`:

```env
AUTH0_DOMAIN=your-tenant.us.auth0.com
AUTH0_CLIENT_ID=...
AUTH0_CLIENT_SECRET=...
AUTH0_AUDIENCE=https://raketech-api
```

## 3. Start the app with Docker

```bash
docker compose up -d --build
```

Install PHP dependencies and generate app key:

```bash
docker compose exec php composer install
docker compose exec php php artisan key:generate
docker compose exec php php artisan config:clear
docker compose exec php php artisan cache:clear
```

## 4. Open the app

- App (Nginx): [http://localhost](http://localhost)
- Vite dev server: [http://localhost:5173](http://localhost:5173)

Login route:

- [http://localhost/login](http://localhost/login)

After successful login you will be redirected to:

- [http://localhost/countries-flags](http://localhost/countries-flags)

## Main routes

- `GET /` - welcome page
- `GET /login` - Auth0 login
- `GET /callback` - Auth0 callback
- `GET /logout` - Auth0 logout
- `GET /countries-flags` - protected page (Vue)
- `GET /countries-flags/data` - protected backend JSON endpoint

## Notes

- Redis is used as cache backend (`CACHE_STORE=redis`).
- The countries provider is abstracted through `CountryProvider` so the external API can be replaced easily.
