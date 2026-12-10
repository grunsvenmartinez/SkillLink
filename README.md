# SkillLink Campus

**Student Peer Tutoring & Study Group Matcher** — a Laravel (Blade) capstone project by Group 4MAN.

Students search for a course code or subject name, view tutors with ratings and availability,
send a booking request, and once the tutor accepts, the student receives a session link or
campus meetup location.

---

## Stack

| Layer | Choice |
|---|---|
| Framework | Laravel 10.50 (PHP 8.1) |
| Language | PHP 8.1.10 |
| Views | Blade (server-rendered, one codebase — no React, no separate API) |
| Auth | Laravel Breeze (Blade) — session-based, BCrypt hashing |
| CSS/JS | Tailwind CSS via Vite, Chart.js |
| Database | MySQL/MariaDB, InnoDB, utf8mb4_unicode_ci |

> **Why Laravel 10 and not the newest?** Laravel 11 and 12 require PHP 8.2+. This machine runs
> PHP 8.1.10 (XAMPP), so Laravel 10 is the latest release that runs here. Upgrading XAMPP's PHP to
> 8.2+ would allow Laravel 12 with no application changes beyond the framework upgrade.

> **Composer note:** Laravel 10 is past its security-support window, so Composer 2.11+ refuses it by
> default. This project's install commands therefore use `--no-blocking`
> (or `COMPOSER_NO_SECURITY_BLOCKING=1`). Nothing in the app depends on those advisories, but the
> dependency should be upgraded before any real production use.

---

## Requirements

- PHP 8.1+ with `pdo_mysql`, `mbstring`, `openssl`, `fileinfo`, `zip`, `curl` (all present in XAMPP)
- Composer 2.x
- Node.js 18+ and npm (for Vite/Tailwind)
- MySQL or MariaDB (through XAMPP / Laragon)

## Setup

1. **Create the database.** In phpMyAdmin:

   ```sql
   CREATE DATABASE skillink_campus
     CHARACTER SET utf8mb4
     COLLATE utf8mb4_unicode_ci;
   ```

   All tables are created by Laravel migrations — never by hand in phpMyAdmin.

2. **Install PHP dependencies.**

   ```bash
   composer install --no-blocking
   ```

3. **Environment file.**

   ```bash
   cp .env.example .env      # Windows: copy .env.example .env
   php artisan key:generate
   ```

   `.env` is configured for phpMyAdmin defaults out of the box:

   ```
   DB_CONNECTION=mysql
   DB_HOST=127.0.0.1
   DB_PORT=3306
   DB_DATABASE=skillink_campus
   DB_USERNAME=root
   DB_PASSWORD=
   ```

4. **Install front-end dependencies and build assets.**

   ```bash
   npm install
   npm run build
   ```

5. **Create the schema and sample data.**

   ```bash
   php artisan migrate --seed
   ```

   `--seed` gives every teammate the same sample subjects, tutors, students and the adviser account.

6. **Run it.**

   ```bash
   php artisan serve
   ```

   Open <http://127.0.0.1:8000>.

---

## Running the tests

```bash
php artisan test
```

The suite runs against an **in-memory SQLite** database (configured in `phpunit.xml`), so
`RefreshDatabase` never touches the MySQL data in `skillink_campus` — it is safe to run while the
app is in use. Every test builds its own rows, so the result does not depend on the seeders.

| File | What it proves |
|---|---|
| `tests/Feature/AuthTest.php` | Registration as student/tutor, adviser role rejected server-side, BCrypt hashing, login/logout, wrong-password rejection, guest redirects |
| `tests/Feature/RoleAccessTest.php` | The `role` middleware on every protected route group — students cannot reach tutor/adviser screens, tutors cannot reach student screens, adviser only sees the report, and writes are blocked too, not just page views |
| `tests/Feature/BookingAcceptTest.php` | The accept transaction: session + slot flag + request status written together, rollback when a second student races for the same slot, no double accept, no past slot, other tutors get 404, students get 403 |
| `tests/Feature/BadgeTest.php` | The badge system: completing a session awards one badge, a second completion does not, a repeat subject reuses the badge definition, students only see their own badges, tutors and the adviser get 403, and the backfill command is idempotent |

---

## Roles

| Role | How it is created | What they can do |
|---|---|---|
| Student | Registration | Search subjects, book sessions, chat with the tutor, rate completed sessions |
| Tutor | Registration | Maintain profile and subjects, set availability, accept or decline requests, chat with students |
| Adviser | Seeder only | View the activity report across all tutors |

Roles are enforced **server-side** with middleware on every protected route — not by hiding buttons.

### Sample accounts (`php artisan migrate --seed`)

Every seeded account uses the password **`password`**.

| Role | Name | Email |
|---|---|---|
| Adviser | Dr. Elena Bautista | `adviser@skillink.test` |
| Tutor | Maria Santos | `maria.santos@skillink.test` |
| Tutor | Paolo Reyes | `paolo.reyes@skillink.test` |
| Tutor | Angela Cruz | `angela.cruz@skillink.test` |
| Tutor | Miguel Dela Torre | `miguel.delatorre@skillink.test` |
| Student | Bea Lopez | `bea.lopez@skillink.test` |
| Student | Ken Tan | `ken.tan@skillink.test` |
| Student | Rica Mendoza | `rica.mendoza@skillink.test` |
| Student | Sam Villanueva | `sam.villanueva@skillink.test` |
| Student | Nina Ocampo | `nina.ocampo@skillink.test` |

The seeders are idempotent — re-running `php artisan db:seed` updates the same rows instead of duplicating them.

Seeding also creates demo tutoring history so the adviser report is never empty on a fresh install: five sessions across four subjects (four completed, one scheduled) and three ratings. Miguel has no sessions on purpose, to demonstrate the LEFT JOIN that keeps zero-activity tutors in the report.

---

## Data model

All tables are InnoDB and reachable only through Laravel migrations. Every foreign key uses `ON DELETE RESTRICT`, and `users` / `subjects` are deactivated with `is_active` instead of being deleted.

| Table | Purpose | Key rules |
|---|---|---|
| `users` | Students, tutors and the adviser | `role` enum, `is_active` flag, tutor `headline` / `bio` |
| `subjects` | Course codes and names | `course_code` unique, `is_active` flag |
| `tutor_subjects` | Which subjects a tutor teaches | unique `(tutor_id, subject_id)` |
| `availability_slots` | A tutor's open session times | unique `(tutor_id, starts_at)`, `is_booked` flag |
| `booking_requests` | A student asking a tutor for a slot | status: pending / accepted / declined / cancelled |
| `sessions` | The booked tutoring session | unique `booking_request_id` (one session per accepted request) |
| `ratings` | Student feedback after a session | unique `session_id` (one rating per session), score 1–5 |
| `messages` | Chat between the student and the tutor | one thread per accepted `booking_request_id`, `read_at` marks messages the other side has not opened |
| `badges` | Badge definitions, one per subject | `subject_id` unique, created the first time it is needed |
| `student_badges` | Badges a student earned | unique `session_id` (one badge per session), unique `reference` code |

A tutor's average rating is never stored — it is calculated with a query over `ratings`.

---

## Database export & ERD

Full instructions live in **[docs/DATABASE.md](docs/DATABASE.md)**: mysqldump commands, the phpMyAdmin
export wizard, restore steps, and the click-by-click route to ERD screenshots in MySQL Workbench or
the phpMyAdmin Designer.

```bash
bash scripts/export-database.sh   # writes both dumps into database/exports/
```

| Artifact | Purpose | In git? |
|---|---|---|
| `database/exports/skillink_campus_structure.sql` | Schema only (11 tables), regenerated by the script | Yes |
| `database/exports/skillink_campus_data_<date>.sql` | Schema + demo rows, for submission/restore | **No** — git-ignored, it holds real accounts |
| `docs/erd.html` | Mermaid ERD rendered in a browser, for an image without either GUI tool | Yes |
| `docs/erd/*.png` | The captured diagrams referenced by the report | Yes (once captured) |

The dump is deliberately made **without** `--databases`, so the file contains no `CREATE DATABASE` or
`USE` statement: importing it can only ever touch the database you name. It was verified by restoring it
into a scratch database and comparing table, foreign-key and row counts.

---

## Security notes

- **Passwords** are hashed with BCrypt (`Hash::make`); the plain value is never stored or logged. Login uses Laravel's session guard, not a hand-rolled cookie.
- **Sessions and CSRF**: every state-changing form is a `POST` with `@csrf`, so a request without a valid token is rejected before the controller runs.
- **Authorisation is server-side**: the `role` middleware guards each route group, and every record is re-checked for ownership — another tutor's booking request returns **404**, not a hidden button.
- **Validation** happens in the controller on every input (role whitelist, 1–5 rating, link *or* meetup location, future-only slots). The browser only mirrors those rules.
- **SQL** goes through Eloquent/the query builder with bound parameters; `LIKE` search input is escaped so `%` and `_` are literal.
- **Double booking** is stopped three ways: the `lockForUpdate` transaction, the `is_booked` flag, and a unique index on `(tutor_id, starts_at)` as the last line of defence.
- **Ratings** are limited by a unique index on `session_id` plus a check that the rater is that session's student and the session is completed.

---

## Deployment notes

This is a standard PHP/Laravel application. It needs a PHP host or VPS with MySQL — it will not run on a
static host, Netlify/Vercel, or any platform without PHP.

1. **Server**: PHP 8.1+ with `pdo_mysql`, `mbstring`, `openssl`, `fileinfo`, `zip`, `curl`; MySQL 5.7+/MariaDB 10.3+; Node 18+ only to build assets.
2. **Document root** must be the `public/` directory, never the project root — `.env`, `storage/` and the source must stay outside the web root.
3. **Dependencies**: `composer install --no-dev --optimize-autoloader --no-blocking`.
4. **`.env`**: `APP_ENV=production`, `APP_DEBUG=false`, `APP_URL=https://your-domain`, `APP_KEY` generated on the server, a dedicated MySQL user (not `root`) with only the privileges the app needs, and real SMTP credentials if mail is enabled.
5. **Assets**: `npm ci && npm run build`, then deploy the generated `public/build` directory (or build on the server).
6. **Schema**: `php artisan migrate --force`. Never run `migrate:fresh` or `db:wipe` against a live database — it destroys real bookings.
7. **Caches**: `php artisan config:cache && php artisan route:cache && php artisan view:cache`; clear them (`php artisan optimize:clear`) after every deploy that changes config or routes.
8. **Permissions**: `storage/` and `bootstrap/cache/` writable by the web-server user; everything else read-only.
9. **HTTPS** with a valid certificate, and `SESSION_SECURE_COOKIE=true` in `.env` so the session cookie is only sent over TLS.
10. **Serving**: Apache/nginx with `php-fpm` (`php artisan serve` is for development only). Point the vhost at `public/` and let Laravel's front controller handle routing.
11. **Backups**: a nightly `mysqldump` of `skillink_campus` plus the `storage/app` directory; test a restore before the defense.

Operational notes:

- **Chart.js** is loaded from the jsDelivr CDN, so the adviser report needs outbound internet access in the browser. To run fully offline, download `chart.umd.min.js` into `public/vendor/` and change the one `<script src>` in `resources/views/adviser/report.blade.php`.
- **Queues** are not used (`QUEUE_CONNECTION=sync`) and `MAIL_MAILER=log` writes mail to `storage/logs/laravel.log`, so no worker or mail service is required for the demo. Switching to real email means setting the SMTP values and running `php artisan queue:work` only if a queued mailer is chosen.
- **Upgrading**: Laravel 10 is the last release supporting PHP 8.1. Moving to PHP 8.2+ on the host allows Laravel 11/12, which is the recommended path before any long-term production use.

---

## Project status

| Module | Scope | State |
|---|---|---|
| 0 | Environment, Laravel install, `.env`, git | Done |
| 1 | Breeze auth, role field, role middleware, design tokens | Done |
| 2 | Migrations, models, relationships, seeders | Done |
| 3 | Tutor profile + subjects CRUD | Done |
| 4 | Availability slots CRUD | Done |
| 5 | Search and matching | Done |
| 6 | Booking request + accept transaction (double-booking protection) | Done |
| 7 | Ratings | Done |
| 8 | Activity report + Chart.js | Done |
| 9 | Polish, feature tests, README, deployment notes | Done |
| 10 | Database export and ERD screenshots | Done |
| 11 | Session badges | Done |

## Chat

A conversation opens as soon as the tutor accepts a booking request. Both people reach it from
**Messages** in the navigation, from an accepted booking on the student's bookings page, or from
the tutor's sessions list.

- The chat belongs to the booking request, so one accepted request means one conversation.
- Only the student and the tutor of that request can open or write in it. Anyone else gets a 404.
  Pending, declined and cancelled requests have no chat.
- Opening a conversation marks the other person's messages as read, which drives the "new" badge
  on the conversation list.
- Messages are saved and the page reloads on send. There is no live push, so a reply appears the
  next time the page is opened or refreshed.

## Badges

A student earns a badge the moment their tutor marks a session as completed. The badge is proof
of that finished session, so it keeps the subject, the tutor, the date and time, and a reference
code such as `SKL-IT210-0001`.

- The shelf is at **/badges**, linked from **Badges** in the navigation and shown as a card on the
  student's profile page.
- One badge definition per subject, so the same "Database Management Systems Session Badge" is
  given to every student who finishes an IT210 session. Each student's row in `student_badges`
  is their own copy with their own tutor, date and reference. Repeat a subject and the card shows
  how many times you earned it.
- The badge is written in the same transaction as the completion, so a session cannot be completed
  without its badge, and `unique(session_id)` stops a second badge for the same session.
- Only students can open `/badges`; the role middleware returns 403 for tutors and the adviser.
- Completed sessions from before this feature can be given their badges once:

  ```bash
  php artisan badges:backfill
  ```

  The command is safe to run again — it skips sessions that already have a badge.

## Future improvements (out of scope for this capstone)

- Adviser verification/approval of tutor profiles
- Resource and study-notes repository
- Study group creation and joining (booking is 1-to-1 only)

## License

Academic capstone project — Group 4MAN.
