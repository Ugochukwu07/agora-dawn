# Hydrogen Tech Store

An e-commerce platform for **Hydrogen Technologies Software Solutions** — technology products sold to professionals, businesses, and modern workspaces. Built with a senior, minimal, institutional design language rather than a consumer-gimmicky storefront look.

## What's in the app

**Storefront**
- Homepage with hero, category grid, and featured products pulled from the catalogue
- Product catalogue with live search, category filter, price range, and sorting (Livewire)
- Product detail pages and category pages
- Cart (add/update/remove) with a live cart badge in the nav
- Checkout with saved addresses, order creation, and card payment via **Paystack** or **Flutterwave**, verified through provider webhooks
- Order confirmation and order lookup by order number
- Customer account area with address book management

**Admin**
- Role-gated admin area (separate `/admin/login`, `spatie/laravel-permission` roles)
- Category and product CRUD, including image uploads
- Store settings management
- Dashboard shell for store metrics

**Platform**
- Auth via Laravel Fortify (login, registration, password reset)
- A shared Blade component library (`x-button`, `x-badge`, `x-product-card`, `x-forms.*`) built on a documented design system — see [Design system](#design-system) below
- Automated deploy to a cPanel host on every push to `main`

## Tech stack

| Layer | Choice |
| --- | --- |
| Framework | Laravel 13 (PHP ^8.3) |
| Interactivity | Livewire 4 |
| Styling | Tailwind CSS v4 (CSS-based `@theme`, no `tailwind.config.js`) |
| Auth | Laravel Fortify |
| Authorization | spatie/laravel-permission |
| Database | MySQL |
| Payments | Paystack, Flutterwave |
| Local dev | Laravel Herd |
| CI/CD | GitHub Actions → cPanel (lftp) |

## Getting started

This project is served locally by [Laravel Herd](https://herd.laravel.com) at `http://agora.test` — you don't need to run a dev server yourself.

```bash
composer install
npm install

cp .env.example .env
php artisan key:generate

php artisan migrate --seed
npm run dev   # or: npm run build
```

`php artisan migrate --seed` creates a test customer (`test@example.com`) and, in local environments, an admin user plus a sample catalogue.

### Environment variables of note

- `PAYMENT_DEFAULT_GATEWAY` — `paystack` or `flutterwave`
- `PAYSTACK_SECRET_KEY` / `PAYSTACK_PUBLIC_KEY`
- `FLUTTERWAVE_SECRET_KEY` / `FLUTTERWAVE_PUBLIC_KEY` / `FLUTTERWAVE_WEBHOOK_SECRET_HASH`
- `DEPLOY_TOKEN` — shared secret checked by the post-deploy hook (`/api/deploy/run-tasks`); must match the `DEPLOY_TOKEN` GitHub Actions secret

## Testing

```bash
php artisan test --compact
vendor/bin/pint --dirty --format agent   # code style, after any PHP change
```

## Design system

All UI follows the Hydrogen Tech Store design system: navy/green brand palette, an Inter type scale, and restrained motion — no gradients, neon colors, or gamified UI. The tokens live in `resources/css/app.css` (Tailwind v4 `@theme`), and the rule for using them is recorded in `.ai/rules/views.md`. Build new UI from the existing Blade components (`x-button`, `x-badge`, `x-product-card`, `x-forms.input/textarea/select/checkbox`) rather than one-off markup.

## Deployment

Every push to `main` runs `.github/workflows/deploy.yml`, which builds the app, ships changed code/vendor/assets to `agora.hydrogentech.com.ng` over FTP, and calls a token-gated endpoint to run `migrate` and refresh caches. It can also be triggered manually (`workflow_dispatch`) to force a full redeploy.

### Production checklist

- **Cron job (required):** add one cPanel cron job running `* * * * * php /home/<user>/artisan schedule:run >> /dev/null 2>&1`. This is what actually fires the scheduled tasks in `routes/console.php`:
  - `orders:release-expired-reservations` — releases stock held by abandoned checkouts.
  - `queue:work --stop-when-empty` — processes queued jobs (all order/payment/shipment notifications are queued). Without this cron, queued notifications and reservation cleanup silently never run.
- **Production `.env` overrides** (differ from the local `.env.example` defaults):
  - `APP_ENV=production`, `APP_DEBUG=false`
  - `LOG_CHANNEL=daily`, `LOG_LEVEL=warning`
  - `SESSION_SECURE_COOKIE=true` (site is served over HTTPS)
- **Monitoring failed jobs:** check `/admin/failed-jobs` in the admin panel, or run `php artisan queue:failed` / `php artisan queue:retry {id}` from the server.
