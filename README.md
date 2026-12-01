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

## Roles

| Role | How it is created | What they can do |
|---|---|---|
| Student | Registration | Search subjects, book sessions, rate completed sessions |
| Tutor | Registration | Maintain profile and subjects, set availability, accept or decline requests |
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

A tutor's average rating is never stored — it is calculated with a query over `ratings`.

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
| 9 | Polish, feature tests, README, deployment notes | Pending |
| 10 | Database export and ERD screenshots | Pending |

## Future improvements (out of scope for this capstone)

- In-app messaging between students and tutors
- Adviser verification/approval of tutor profiles
- Resource and study-notes repository
- Study group creation and joining (booking is 1-to-1 only)

## License

Academic capstone project — Group 4MAN.
