# Aloe Gel Fernandez · Developer Portfolio

A content-managed portfolio for a full-stack developer working across web, Windows, Android, data integrations, and document automation.

## Requirements

- PHP 8.2+ with Composer 2 and the Laravel PHP extensions, including PDO MySQL, GD with JPEG/PNG/WebP, Fileinfo, Mbstring, and XMLWriter
- MySQL 8 for production and a dedicated development database
- Node.js 22+ and npm for builds. Keep Node available on the server if you run SSR.
- A transactional email provider in production

## Local installation

```sh
composer install
npm ci
cp .env.example .env
php artisan key:generate
```

On PowerShell, use `Copy-Item .env.example .env` for the copy step. Configure `DB_HOST`, `DB_DATABASE`, `DB_USERNAME`, and `DB_PASSWORD` in `.env`. Create a database and a dedicated account with access to that database. Use a UTF-8 database.

```sql
CREATE DATABASE portfolio CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci;
```

Run the install and development commands in the project directory.

```sh
php artisan migrate --seed
php artisan portfolio:admin admin@example.com
php artisan serve
```

Run `npm run dev` and `php artisan queue:work --tries=3` from separate terminals. Visit `http://localhost:8000` and sign in for the first time at `/login`. The admin command reads the password without echoing it. Use the `--reset` option to rotate an existing administrator’s password. Account creation and recovery use the server console. Fortify handles authentication and login throttling, and policy checks protect every admin resource.

For a development setup without MySQL, create an empty `database/database.sqlite` file, set `DB_CONNECTION=sqlite`, then remove the `DB_DATABASE` override from `.env` so Laravel uses the default file path.

## Content setup

Edit the profile and availability in **Portfolio studio → Profile**. The seeder installs the supplied skills and service descriptions plus a case study for this repository. Add approved project descriptions and screenshots, career and education records, certifications, and a PDF résumé in the studio. Drafts stay private until published. The latest published résumé by upload order is the one linked from the portfolio. Keep employer and client information out of published content unless you have approval to share it.

Enable **Show public blog** in Site settings to publish the optional blog. Article text supports paragraphs and line breaks. Turn on **Allow search engine indexing** once the public content is ready. The site starts with indexing disabled. The seeder uses existing records when run again with the same seed keys. After editing seeded names or slugs, run migrations without seeding.

To show an approved repository, enter its full GitHub name (for example, `aloe-gel/Portfolio`) on a published project. Only the named repository is requested. Its API response must confirm public visibility and the exact repository name before the site displays its URL, language, stars, and forks. The service caches results for ten minutes and omits unavailable statistics. If a repository is withdrawn, clear the project’s repository field and the relevant cache before making the repository private.

## Environment configuration

| Setting | Purpose |
| --- | --- |
| `APP_URL` | Canonical HTTPS origin used in metadata, links, and email |
| `APP_ENV`, `APP_DEBUG`, `APP_KEY` | Use `production`, `false`, and a stable key unique to the deployment |
| `DB_*` | MySQL connection and scoped runtime credentials |
| `SESSION_DRIVER`, `CACHE_STORE`, `QUEUE_CONNECTION` | Database defaults work on one or multiple PHP nodes using the same database |
| `SESSION_SECURE_COOKIE`, `SESSION_ENCRYPT` | Set both to `true` in HTTPS production |
| `MAIL_*`, `PORTFOLIO_INQUIRY_RECIPIENT` | Mail transport, verified sender, and the recipient of new-inquiry notifications |
| `PORTFOLIO_GITHUB_TOKEN` | Optional server-side token for GitHub API quota. Use a least-privilege token and keep it out of Vite variables and source control. |
| `INERTIA_SSR_ENABLED`, `INERTIA_SSR_URL` | Control SSR and point Laravel to the internal rendering service |

The contact form validates service and budget selections, applies a honeypot and IP rate limits, and stores the inquiry before queuing notification email. The administrator reads the message in the studio. A notification only includes the selected service and a link to the protected record. Configure the trusted proxy boundary for correct client IPs and HTTPS detection if the app is behind a reverse proxy.

## Production deployment

### Vercel

Use the **Container** framework preset for this Laravel app. `Dockerfile.vercel` selects that preset when Vercel detects a frontend framework. Use the project's root directory and clear any custom Install, Build, or Output Directory overrides so Vercel builds the image. The image installs Composer and npm dependencies, builds the Vite assets with PHP available for Wayfinder, and serves Laravel with FrankenPHP. Inertia renders pages in the browser on this deployment.

Set `APP_KEY`, `APP_URL`, and `ASSET_URL` in Vercel. Use the deployment's HTTPS origin for both URLs. Configure a reachable MySQL database with the `DB_*` environment variables and run `php artisan migrate --force` against it from a release environment with database access. Create an administrator there with `php artisan portfolio:admin your-email@example.com`. The image excludes the local SQLite database and uploads.

Vercel container storage is temporary. The current screenshot and résumé uploads use local storage, so they need a durable storage backend before those features can be used reliably on Vercel. Run the inquiry queue worker separately if email notifications are enabled.

### PHP server

1. Configure the web server’s document root as `public/`, enforce HTTPS, and forward application paths to `public/index.php`. Serve static assets directly. Provide correct forwarded headers at the app’s trusted proxy. Set upload and POST limits large enough for a 10 MB PDF plus form overhead.
2. Install dependencies and build. Keep the two lockfiles. Deploy both `public/build` and `bootstrap/ssr` from the build if you use SSR.

   ```sh
   composer install --no-dev --prefer-dist --optimize-autoloader --no-interaction
   npm ci
   npm run build
   php artisan migrate --force
   php artisan optimize
   ```

3. Make `storage` and `bootstrap/cache` writable by PHP. Persist `storage/app/private/portfolio` across releases. For multiple PHP nodes, use shared persistent storage for those uploads. The app serves media through publication-checked routes, so a public storage symlink is unnecessary. Back up the database, private uploads, and app key.
4. Supervise `php artisan queue:work --tries=3 --timeout=60` for inquiry notifications. Restart workers on release with `php artisan queue:restart`. Configure SMTP, verify live email delivery, and monitor failed jobs and write errors.
5. Supervise `php artisan inertia:start-ssr` with access to Node and the SSR bundle. Keep its port internal. Restart the process on each asset release and check `php artisan inertia:check-ssr`. Set `INERTIA_SSR_ENABLED=false` and rebuild the configuration cache when deploying without SSR.
6. Provision the administrator using the console command. Confirm `/up`, the public pages, `/login`, a contact delivery, and a résumé download. Enable indexing in the studio and verify `/robots.txt` and `/sitemap.xml` once ready.

## Architecture and verification

The application is a Laravel monolith using Inertia 2, Vue 3 with TypeScript, Tailwind 4, and source-owned shadcn-vue components built on Reka UI. Wayfinder generates typed route bindings from Laravel during development and builds. Fortify, the portfolio policy, and Laravel Form Requests enforce authentication, authorization, and validation. Eloquent uses dedicated tables and relationships for content. The admin resource registry defines common forms and CRUD rules in one place. Public controllers explicitly select fields for presentation, especially on projects and repository statistics.

Images are limited by size and dimensions, decoded, resized to at most 1600 pixels wide, and re-encoded as WebP. Private storage keeps raw file paths out of the frontend, and the app checks publication before streaming a screenshot or résumé. SVG and other executable file types are excluded from uploads. Screenshot replacement and deletion update database records transactionally. Files created by failed writes are cleaned up.

SEO includes canonical URLs, Open Graph metadata, structured data, and a sitemap of published pages. Inertia SSR is configured and recommended for public discoverability and first paint. It adds a supervised Node process. If it’s disabled or unavailable, Laravel still returns metadata and Inertia renders the page in the browser. Screenshots load lazily; the font is bundled with the application; GitHub statistics load after the project page.

Dashboard metrics are aggregates. A visitor represents one site visit per session per day, project views and résumé downloads count eligible requests, and the dashboard rolls up the most recent 30 calendar days. These counts omit admin traffic, opted-out requests (`DNT` and `Sec-GPC`), and Inertia partial reloads. They estimate usage without a third-party tracker or analytics identity. Look at failed jobs and application logs for delivery and operational failures.

```sh
php artisan test
npm run typecheck
npm run build
vendor/bin/pint --test
```

Pest uses SQLite in memory by default. To exercise MySQL, use a dedicated disposable database and set `DB_CONNECTION=mysql` and its `DB_*` variables in the test process. Tests reset schema and data. GitHub Actions runs formatting, type checking, the client and SSR builds, and the feature suite on SQLite and MySQL 8.
