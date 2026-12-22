# Al-Saadi Shop

Full-stack bilingual (**English / Arabic RTL**) e-commerce platform built with a **decoupled Laravel 11 REST API** backend, a **Nuxt 3 (Vue 3 + Pinia + Tailwind CSS)** storefront, and a dedicated **Blade Admin Portal**.

**Portfolio Case Study:** https://ammaral-saadi.github.io/Portfolio/projects/al-saadi-shop-ecommerce-platform  
**All Live Demos (No Login Required):** https://ammaral-saadi.github.io/Portfolio/demos

---

## Architecture

```text
Al-Saadi Shop/
├── app/                   # Laravel 11 REST API & Admin Portal controllers/models
├── routes/                # api.php (storefront REST API) & web.php (admin portal)
├── resources/views/admin/ # Admin Portal Blade templates
├── frontend/              # Nuxt 3 (Vue 3, Pinia, Tailwind CSS, Stylus) storefront
├── database/              # Migrations & seeders
├── public/                # Public webroot, .htaccess (GZip + caching), uploads/
├── START.bat / STOP.bat   # Silent Windows launcher & stopper
└── docker-compose.yml     # Optional containerized environment
```

## Key Features
- **Decoupled Commerce:** REST API backend serving a fast Nuxt 3 storefront + separate `/portal` Admin Dashboard.
- **Catalog & Shopping:** 1,600+ product capacity, multi-level mega-menu, brand filtering, instant search, wishlist, compare, cart, checkout, and order tracking.
- **B2B & Real-Time Support:** Formal quotation wizard, WebSocket chat (Laravel Echo / Pusher), Google Gemini AI assistant, and WhatsApp direct links.
- **Consistent Design System:** **Burgundy (`#66001F`) & Cream (`#FEFCEF`)** theme across storefront and admin portal with `Plus Jakarta Sans` + `Cairo` typography.

## Performance & Security
- **Caching:** Server-side `cacheRemember()` + `Cache-Control: public, max-age=300` on `/api/v1/common`.
- **Static Assets & Compression:** `mod_deflate` GZip + 1-year `immutable` caching rules in `public/.htaccess`.
- **Security:** Environment secrets, live SQL dumps, service accounts, and private keys are strictly excluded via `.gitignore`.

## Tech Stack
- **Backend:** PHP 8.2+, Laravel 11, MySQL, Laravel Echo / Reverb
- **Frontend:** Nuxt 3, Vue 3, Pinia, Tailwind CSS, Stylus
- **Infrastructure:** Docker Compose, Apache / Nginx, Vite, Composer, npm

## How to Run Locally

### Option 1 — Windows (1-Click, Silent)
1. Copy `.env.example` to `.env` and configure your MySQL database.
2. Double-click **`START.bat`** — silently starts MySQL (if needed), Laravel API (`http://127.0.0.1:8000`), and Nuxt storefront (`http://localhost:3000`).
3. Double-click **`STOP.bat`** when finished.

### Option 2 — Manual CLI
```bash
# Backend
composer install
cp .env.example .env
php artisan key:generate
php artisan migrate --seed
php artisan serve --host=127.0.0.1 --port=8000

# Frontend (new terminal)
cd frontend
npm install
npm run dev
```

## Copyright
© **Ammar Al-Saadi**. All rights reserved.  
*Production `.env` files, live customer data, and private credentials are never committed to this repository.*
