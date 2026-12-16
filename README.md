# DCTech Shop — Multi-Vendor IT E-Commerce & B2B Quotation Platform

[![Live Production](https://img.shields.io/badge/Live%20Production-dctechshop.com-10B981?style=for-the-badge)](https://dctechshop.com)
[![Portfolio Case Study](https://img.shields.io/badge/Architecture-Case%20Study-0F172A?style=for-the-badge)](https://ammaral-saadi.github.io/Portfolio/projects/dctech-shop-ecommerce-platform)
[![Laravel](https://img.shields.io/badge/Laravel-11.x-FF2D20?style=for-the-badge&logo=laravel&logoColor=white)](https://laravel.com)
[![Nuxt](https://img.shields.io/badge/Nuxt-3.x-00DC82?style=for-the-badge&logo=nuxtdotjs&logoColor=white)](https://nuxt.com)
[![MySQL](https://img.shields.io/badge/MySQL-8.0-4479A1?style=for-the-badge&logo=mysql&logoColor=white)](https://mysql.com)
[![Docker](https://img.shields.io/badge/Docker-Compose-2496ED?style=for-the-badge&logo=docker&logoColor=white)](https://docker.com)

> **Live Production Website:** [https://dctechshop.com](https://dctechshop.com)  
> **Architecture Case Study:** [https://ammaral-saadi.github.io/Portfolio/projects/dctech-shop-ecommerce-platform](https://ammaral-saadi.github.io/Portfolio/projects/dctech-shop-ecommerce-platform)

**DCTech Shop** is a production multi-vendor e-commerce and B2B hardware sales platform built for computers, laptops, CCTV, and enterprise networking equipment in Jordan. It pairs a decoupled **Nuxt 3 SSR/PWA storefront** with a **Laravel 11 REST API**, real-time WebSocket chat, hybrid POS, a B2B `WQ-` quotation engine, Arabic PDF product datasheets, and a Google Gemini catalog assistant.

---

## System Architecture

```mermaid
flowchart LR
    A[Nuxt 3 SSR / PWA Storefront<br/>EN LTR & AR RTL] --> B[Laravel 11 REST API<br/>Orders · POS · WQ-Quotes · RBAC]
    B --> C[Laravel Echo / Reverb<br/>Real-Time Chat & Alerts]
    B --> D[Google Gemini API<br/>Catalog Support Chatbot]
    B --> E[DomPDF / mPDF + Ar-PHP<br/>Arabic PDF Datasheets & QR]
    B --> F[(MySQL 8 Database<br/>Catalog · Invoices · Vendors)]
```

## Key Features

- **Decoupled Nuxt 3 Storefront & PWA:** Server-side rendering for SEO, JSON-LD breadcrumbs, automated XML sitemaps, offline PWA caching, side-by-side product comparisons, and seamless **English (LTR) / Arabic (RTL)** switching.
- **Enterprise B2B Quotation Engine (`WQ-`):** Customers and corporate buyers submit bulk quotation requests serialized with `WQ-` IDs, multi-admin assignment, and branded PDF export.
- **Google Gemini AI Catalog Assistant:** Context-aware bilingual customer support assistant injecting live catalog data into multi-turn Q&A.
- **Real-Time Communication:** Live support chat and order status notifications powered by Laravel Echo, Reverb, and Pusher WebSockets.
- **Multi-Vendor & Hybrid POS:** Seller onboarding, vendor wallets, automated commissions, walk-in POS checkout, and synchronized inventory.
- **Automated Arabic PDF Datasheets & Marketing Suite:** Generates print-ready product spec sheets with embedded QR codes (`chillerlan/php-qrcode` + `Ar-PHP` shaping) plus an internal Instagram post designer.

## Quick Start (Local Development)

### Prerequisites
- PHP 8.2+ & Composer 2.x
- Node.js 20+ & npm
- MySQL 8.0+ (or Docker & Docker Compose)

### 1. Clone & Configure Environment
```bash
git clone https://github.com/AmmarAl-saadi/DCTech-Shop.git
cd DCTech-Shop
cp .env.example .env
```
Update `.env` with your local database credentials and optional API keys (`GEMINI_API_KEY`, Pusher/Reverb keys).

### 2. Install & Run Backend (Laravel 11)
```bash
composer install
php artisan key:generate
php artisan migrate
php artisan serve
```

### 3. Install & Run Frontend (Nuxt 3)
```bash
cd frontend
npm install
npm run dev
```

*(Alternatively, launch the containerized stack with `docker-compose up -d`.)*

---

## Author

**Ammar Al-Saadi** — Full-Stack Software Engineer  
[Portfolio](https://ammaral-saadi.github.io/Portfolio) · [LinkedIn](https://www.linkedin.com/in/ammar-al-saadi) · [GitHub](https://github.com/AmmarAl-saadi) · ammar.bzns@outlook.com
