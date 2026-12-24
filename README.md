# Reyken Traders

A Philippine tire storefront built with Laravel 12 and Blade. The storefront uses bundled CSS, JavaScript and fonts. No frontend build step is needed to browse the store.

## Local development

Use PHP 8.2 or later with the Laravel extensions and PDO SQLite, plus Composer. Run these commands in PowerShell for a new checkout.

```powershell
composer install
if (!(Test-Path .env)) { Copy-Item .env.example .env }
php artisan key:generate
if (!(Test-Path database/database.sqlite)) { New-Item database/database.sqlite -ItemType File }
php artisan migrate
php artisan db:seed
php artisan storage:link
php artisan serve
```

Open [the local store](http://127.0.0.1:8000). For an existing installation keep your application key, database and uploads. Back up the database before running pending migrations. Set your database connection through the environment. The sample product seeder copies the bundled photos into public storage and skips matching product names. Skip seeding for a live store.

## Seller access

Register a customer account. An operator with console access can promote an existing account after verifying its identity. Replace the example username with the registered username.

```sh
php artisan shop:promote your_username
```

Sign back in and open Inventory. There is no shared seller password. Use separate seller and customer accounts. Sellers can archive and republish tires, mark bestsellers, and manage orders. Blank stock means untracked. A zero quantity means sold out. The maximum quantity per tire per order is 99.

## Operations

- The catalog includes sample pricing, sizes, specifications and images. Verify each listing and set stock before accepting live orders.
- Guests keep their cart in the session. Signing in merges the cart into the customer account. Saved tires last until the session ends.
- Checkout uses Philippine peso amounts and Philippine mobile numbers. The total is the sum of the line items. There is no separate delivery fee, tax engine or carrier integration.
- Cash on Delivery is enabled. Set both `GCASH_NUMBER` and `GCASH_NAME` only after confirming the recipient. This provides manual GCash reference collection. Verify the transfer separately before confirming an order. No automated payment processing or refunds are implemented.
- Pending orders retain the legacy database value `Undelivered`. Follow the sequence Pending → Confirmed → Shipped → Delivered. Rejecting a pending or confirmed order restores tracked inventory. Delivered and rejected orders remain in history.
- Password recovery uses Laravel mail. Local mail defaults to the log. Configure a mail transport, sender and `APP_URL` for real email delivery.
- Keep the database, credentials and logs out of Git. Rotate credentials previously committed to repository history. For deployment use HTTPS, a web root of `public/`, `APP_ENV=production`, `APP_DEBUG=false`, secure session cookies and persistent storage. The development server is for local use.

## Tests

`php artisan test` runs the storefront tests with in-memory SQLite. The suite covers catalog search, cart merging, checkout, pricing, inventory, receipts, account updates, password resets and seller access.

## Railway and Supabase

Railway builds the Laravel app from GitHub with Railpack. The production service uses Supabase PostgreSQL over TLS and a persistent Railway volume for photos. Each developer can keep an independent SQLite database. Local data does not automatically synchronize with production.

1. Provision a PostgreSQL login with access to a private `reyken` schema. Grant it USAGE and CREATE on that schema for Laravel migrations. Keep the schema outside the Supabase Data API. Do not grant access to the `anon` or `authenticated` roles.
2. Mount a persistent volume at `/app/storage/app/public` before starting the Railway service. Set `RAILPACK_PHP_EXTENSIONS=pdo_pgsql` and `RAILPACK_SKIP_MIGRATIONS=true`. The startup script runs migrations before Railpack starts the web server.
3. Set a unique production `APP_KEY`, the HTTPS `APP_URL`, and `DB_HOST`, `DB_PORT`, `DB_DATABASE`, `DB_USERNAME`, `DB_PASSWORD` as private service variables. Use port 5432 on the direct connection with IPv6 egress enabled, or use the Supabase session pooler and its project-qualified username. Never commit credentials.
4. Use database-backed sessions and cache, synchronous queues, and a real mail transport for password recovery. Production password reset requests are disabled when the mailer is set to log or array.
5. `deploy/railway.sh` runs pending migrations and `shop:initialize`. The first run populates an empty catalog and copies missing bundled photos. Later starts retain seller changes and uploaded files. Check `/up`, the storefront, product images and cart after deployment.

Only run database tests against a disposable database. The test suite resets the schema. Keep production credentials out of the local test environment.

## Assets

The storefront uses Unbounded for headlines and Inter for body text. Both are bundled with their licenses in [public/fonts](public/fonts). The tire photos are the supplied catalog files in [uploads](uploads). The [campaign artwork notes](ARTWORK.md) document the owner-supplied hero photo and driving style artwork.
