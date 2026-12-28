# HealTalks

Website and booking system for HealTalks, built with Laravel 12 (PHP 8.2+, MySQL or MariaDB).

## Run it on your computer

    composer install
    copy .env.example .env          (then fill in the database details)
    php artisan key:generate
    php artisan migrate
    php artisan healtalks:admin     (creates your admin login)
    php artisan serve

Open http://localhost:8000. The staff dashboard is at /admin.

For testing, set `APP_ENV=local`, `MAIL_MAILER=log`, `ONLINE_PAYMENTS=true` and `DEMO_PAYMENTS=true` in `.env`, and run
`php artisan db:seed --class=SampleHoursSeeder` to give every therapist working hours.

## Where things are

| To change | Open |
|---|---|
| Fees, packages, therapists, booking rules | `config/healtalks.php` |
| Page text | `resources/views/pages/` |
| Header, menu, footer | `resources/views/partials/` |
| Styles, scripts, images | `public/assets/` |
| Web addresses | `routes/web.php` |
| Booking logic | `app/Services/` |

## Go live

1. Point the domain at the `public` folder.
2. In `.env`: `APP_ENV=production`, `APP_DEBUG=false`, the real `APP_URL`, database, mail and Razorpay details,
   `SESSION_SECURE_COOKIE=true`, `DEMO_PAYMENTS=false`.
3. Run `composer install --no-dev --optimize-autoloader`, `php artisan migrate --force` and `php artisan optimize`.
4. Online payments are off until `ONLINE_PAYMENTS=true`; until then bookings are confirmed without payment.
   To turn them on, fill in the three `RAZORPAY_` values, set it to `true` and run `php artisan optimize`.
5. In Razorpay, add the webhook `https://your-site/api/webhook` for `payment.captured` and `order.paid`.

**Back up `APP_KEY` from `.env` and never change it.** Therapy notes are encrypted with it, and nobody can read them without it.

Run `php artisan optimize` again after changing `.env` or `config/healtalks.php`.

## Tests

    php artisan test
