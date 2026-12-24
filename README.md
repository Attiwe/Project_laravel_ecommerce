# Beauty Store — Cosmetics E-commerce

A Laravel + Livewire + Filament e-commerce application being prepared for a cosmetics and personal-care storefront.

## Current capabilities

- Product catalog with categories, brands, images, pricing and stock quantities.
- Cosmetics product details: size/volume, skin type, hair type, ingredients, usage instructions and warnings.
- Product filtering by category, brand, featured status, sale status and maximum price.
- Cart values are refreshed from the database so the browser cookie is not treated as the source of truth for price or stock.
- Checkout supports Cash on Delivery (COD), validates stock inside a database transaction and stores order item prices from the database.
- Inventory is reserved when an order is placed and restored once when an order is cancelled.
- Filament admin resources for products and orders, with an explicit administrator email allowlist.

## Local setup

1. Install PHP dependencies with `composer install`.
2. Install frontend dependencies with `npm install`.
3. Copy `.env.example` to `.env` and configure the database.
4. Generate the application key with `php artisan key:generate`.
5. Configure the administrator email:
   - Set `FILAMENT_ADMIN_EMAILS` to a comma-separated list of trusted administrator email addresses.
   - For a new local database only, optionally set `ADMIN_SEED_EMAIL`, `ADMIN_SEED_PASSWORD` and `ADMIN_SEED_NAME` before running the seeder.
   - Use a strong unique password. No default administrator password is created.
6. Run `php artisan migrate --seed`.
7. Build frontend assets with `npm run build`.
8. Start the application with `php artisan serve`.

The seeder does not truncate the users table. Existing users are preserved.

## Admin access

The Filament panel is available at `/admin`. Only authenticated users whose email is listed in `FILAMENT_ADMIN_EMAILS` can access it. Make sure the allowlist contains the email of the administrator account you actually use.

## Store configuration still required before launch

- Add the store's real brands, products, images, prices and stock.
- Confirm shipping providers, service areas and delivery fees.
- Publish customer support details and return/refund policies.
- Configure production mail, backups, HTTPS, logging and monitoring.
- Add and test an Egyptian online payment provider if online payments are required. COD is the currently implemented checkout method.

## Important

Product ingredient lists, usage directions and warnings must be supplied and verified by the store's product suppliers. The application does not validate cosmetic regulatory compliance or make medical claims.
