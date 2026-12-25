# Noah Anderson — Door Portfolio (Laravel + Blade + React 19 + Vite)

Full-stack portfolio built with **Laravel 13**, **PHP 8.3+**, **Blade**, **React 19**, **Tailwind CSS v4**, **Vite 8**, and **SQLite**.

## Local Development

```bash
composer install
cp .env.example .env
php artisan key:generate
php artisan migrate
npm install
npm run build
php artisan serve
```

## Features
- **4 Interactive 3D Painted Doors** (`SEO Expert`, `Meta Ads`, `Google Ads`, `Shopify Store`)
- **Selected Work Ledger** with React underline filters and breakdown modal
- **Pricing & Retainers** with live Monthly / Quarterly (−15%) switcher
- **Interactive Growth Playbooks** with persisted checklist progress
- **Command Palette (`Ctrl+K`)**, Sonner toast notifications, and dark/light mode
- **Real Laravel Enquiry Pipeline** (`POST /enquiries` -> SQLite -> `/admin/enquiries`)

## Cloudflare Workers Static Export

```bash
npm run build
php scripts/prerender.php
cf deploy ./dist
```
