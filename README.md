# Faith & Fun Global Foundation — Website & Admin Dashboard

A Laravel 12 + MySQL implementation of the Faith & Fun Global Foundation website, cloned from the saved SingleFile pages in `docs/` (Home, About, Programmes, Our Impact, Reports, Contact) with a full admin dashboard.

## Tech Stack

- **Laravel 12** (PHP 8.2+, latest compatible)
- **MySQL** database: `faith`
- **CSS**: compiled Tailwind CSS recovered from the original site (merged into `public/css/app.css`) plus `public/css/site.css` for forms/carousels/lightbox/report content
- **JS**: vanilla JS (`public/js/site.js`) for hero/feature carousels, gallery filtering & lightbox, contact form switching, mobile menu, donation amount presets
- **Spatie Laravel Sitemap** (`spatie/laravel-sitemap`) for `sitemap.xml`
- **Paystack** integration via Laravel HTTP client (initialize, verify, webhook)
- **Captcha**: built-in math challenge + Google reCAPTCHA v2, Cloudflare Turnstile, hCaptcha

## Setup

```bash
composer install

# Configure .env (already set for local WAMP MySQL: database "faith", user root, no password)
# DB_CONNECTION=mysql
# DB_HOST=127.0.0.1
# DB_PORT=3306
# DB_DATABASE=faith
# DB_USERNAME=root
# DB_PASSWORD=

php artisan migrate:fresh --seed
php artisan serve
```

The database `faith` must exist in MySQL. `migrate:fresh --seed` creates all tables and seeds the original page content, gallery, reports, legal pages, settings, SEO entries, sitemap entries and the admin user.

> If you only need to add new migrations later, run `php artisan migrate`.

## Admin Dashboard

- **URL:** `/admin/login` (dashboard at `/admin`)
- **Email:** `admin@faithandfunglobalfoundation.org`
- **Password:** `password`

The seeded admin credentials can be overridden with `ADMIN_EMAIL` and `ADMIN_PASSWORD` in `.env` before seeding. Change the password after first login from **My Profile**.

### Admin Features

- **Dashboard** — donation totals/counts, pending donations, submissions, content counts, recent activity
- **Contact Submissions** — search/filter by type & status, view details, update status (New / Read / Replied / Archived), delete
- **Donations** — list/filter donations, view status & metadata, manually mark bank transfers completed/pending, delete records
- **Reports** — create/edit/delete impact reports with cover image upload, up to 4 stats, HTML body, optional PDF and external URL; auto-syncs sitemap + SEO entry
- **Gallery** — upload/manage home-page gallery photos, categories (Education / Events / Activities), featured tiles, visibility and sort order
- **Pages & Policies** — manage legal pages (`/privacy-policy`, `/terms-of-service`, `/safeguarding-policy`) and custom pages; auto-syncs sitemap + SEO entry
- **SEO** — per-page meta title, description, keywords, OG image, canonical URL and robots directive. Global defaults live in Settings → SEO & Scripts
- **Sitemap** — manage `sitemap.xml` entries (path, label, priority, changefreq, enabled) and view `/sitemap.xml` / `/robots.txt`
- **Settings** — grouped tabs: General & Contact, SEO & Scripts (GA ID, custom head/body scripts, robots.txt), Donations & Paystack (keys, currency, preset amounts, bank details), Captcha & Forms (provider & keys), Sitemap
- **My Profile** — update administrator name/email and change password

## Donations

The donation form is on `/contact?form=donation` (and linked from "Support", "Give Today", etc.).

- **Bank transfer**: Creates a pending donation with a unique reference (`FFG-XXXXXXXXXX`), then shows a receipt/transfer page with your bank details from Settings → Donations & Paystack. Update the seeded placeholder bank details (`Example Bank`, `0123456789`) before going live.
- **Paystack**: Enable in Settings → Donations & Paystack, enter public/secret keys, choose currency. The webhook URL to configure in your Paystack dashboard is:
  `https://your-domain/payments/paystack/webhook`
  Callback handling is at `/donations/callback`; verification updates the donation and the public receipt page is `/donations/{reference}`.

## Captcha

Enabled by default with the **Internal math challenge** (no keys required). In Settings → Captcha & Forms you can switch to Google reCAPTCHA v2, Cloudflare Turnstile, or hCaptcha and enter the site/secret keys. Captcha + honeypot protection is applied to all contact forms and the donation form.

## Frontend Pages & Routes

| Page | URL |
| --- | --- |
| Home | `/` |
| About | `/about` |
| Programmes | `/programmes` |
| Our Impact | `/impact` |
| Reports | `/reports` |
| Report detail | `/{report-slug}` (seeded: `/positive-paternity-2026-impact`) |
| Contact & forms | `/contact` (`?form=donation\|volunteer\|partnership\|sponsor\|enquiry`) |
| Legal / policy pages | `/privacy-policy`, `/terms-of-service`, `/safeguarding-policy` |
| Sitemap / Robots | `/sitemap.xml`, `/robots.txt` |
| Donation receipt | `/donations/{reference}` |

## Assets

- Original images extracted from the saved pages: `public/images/` (hero, about, programmes, gallery, team, report cover, logo, favicon, map placeholder)
- Font: `public/fonts/montserrat.woff2`
- CSS: `public/css/app.css` (compiled original Tailwind CSS), `public/css/site.css`, `public/css/admin.css`
- JS: `public/js/site.js`, `public/js/admin.js`
- Admin uploads are stored in `public/uploads/` (`gallery/`, `reports/`)

The original saved HTML exports remain in `docs/` for reference.

## Tests

```bash
php artisan test
```

Feature tests cover public pages, SEO tags, sitemap/robots, contact submissions + captcha/honeypot, donations (bank transfer, Paystack initialize/verify/webhook), admin authentication, settings, submissions, donations, gallery, reports, pages, SEO and sitemap management.
