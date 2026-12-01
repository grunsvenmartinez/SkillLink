# Database export & ERD — documentation guide

Everything needed to export `skillink_campus`, restore it, and produce the ERD screenshots for the
capstone report. Written for **Windows + XAMPP** (MariaDB 10.4) with the CLI as the primary path and
phpMyAdmin / MySQL Workbench as the GUI paths.

Contents:

1. [What is in the database](#1-what-is-in-the-database)
2. [Relationships (ERD source)](#2-relationships-erd-source)
3. [Export with mysqldump](#3-export-with-mysqldump)
4. [Export from phpMyAdmin](#4-export-from-phpmyadmin)
5. [Restore / import the dump](#5-restore--import-the-dump)
6. [ERD screenshots — MySQL Workbench](#6-erd-screenshots--mysql-workbench)
7. [ERD screenshots — phpMyAdmin Designer](#7-erd-screenshots--phpmyadmin-designer)
8. [ERD screenshot checklist](#8-erd-screenshot-checklist)
9. [Verifying an export](#9-verifying-an-export)
10. [Troubleshooting](#10-troubleshooting)

---

## 1. What is in the database

`skillink_campus` holds **11 tables**: the 7 application tables and 4 framework tables created by Laravel.

| Table | Type | Purpose | Key rules |
|---|---|---|---|
| `users` | application | Students, tutors, one adviser | `email` unique, `role` enum, `is_active` |
| `subjects` | application | Course catalogue | `course_code` unique, `is_active` |
| `tutor_subjects` | application | Tutor ↔ subject pivot | unique `(tutor_id, subject_id)` |
| `availability_slots` | application | A tutor's open times | unique `(tutor_id, starts_at)`, `is_booked` |
| `booking_requests` | application | Student asks for a slot | `status` enum, 4 FKs |
| `sessions` | application | Confirmed tutoring session | unique `booking_request_id` |
| `ratings` | application | Feedback on a completed session | unique `session_id`, `score` 1–5 |
| `migrations` | framework | Which migrations ran | — |
| `failed_jobs` | framework | Failed queue jobs (unused) | — |
| `password_reset_tokens` | framework | Password reset flow | — |
| `personal_access_tokens` | framework | Sanctum tokens (unused) | — |

Every table is **InnoDB** with **utf8mb4_unicode_ci**. There are **15 foreign keys** and all use
`ON DELETE RESTRICT`: a tutor, student, subject or slot that is referenced cannot be deleted out from
under the history. Deactivation is done with `is_active` instead of deletion.

> **Why is there no framework `sessions` table?** `sessions` is a *domain* table here (a tutoring
> session), and `.env` keeps `SESSION_DRIVER=file`, so Laravel stores PHP sessions on disk. Never run
> `php artisan session:table` on this project — it would try to create a second, conflicting table.

Column-level detail is in the migrations, in [`docs/erd.html`](erd.html) and in the exported
`database/exports/skillink_campus_structure.sql`.

---

## 2. Relationships (ERD source)

```mermaid
erDiagram
    users ||--o{ tutor_subjects : teaches
    subjects ||--o{ tutor_subjects : "is taught by"
    users ||--o{ availability_slots : publishes
    users ||--o{ booking_requests : "requests as student"
    users ||--o{ booking_requests : "receives as tutor"
    subjects ||--o{ booking_requests : "is about"
    availability_slots ||--o{ booking_requests : "is requested in"
    booking_requests ||--|| sessions : becomes
    availability_slots ||--o| sessions : "is scheduled as"
    sessions ||--o| ratings : "is rated by"
    users ||--o{ ratings : "writes as student"
    users ||--o{ ratings : "receives as tutor"
```

Read it as: one `users` row (a tutor) **has many** `availability_slots`; one `booking_requests` row
**becomes exactly one** `sessions` row; one `sessions` row **has zero or one** `ratings` row (a rating
can only exist after a completed session).

The same diagram is rendered by opening **`docs/erd.html`** in a browser — use it if you need an ERD
image and neither GUI tool is available. A captured copy is already committed at
**`docs/erd/skilllink-erd-mermaid.png`** (1500 × 1900), so the report has an ERD even before anyone
runs Workbench.

---

## 3. Export with mysqldump

`mysqldump.exe` ships with XAMPP at `C:\xampp\mysql\bin\mysqldump.exe`. Use **Git Bash** (the project
shell) so the paths and redirection work as written.

### 3.1 The one-command way (recommended)

```bash
bash scripts/export-database.sh
```

It writes two files into `database/exports/`:

| File | Contents | Commit it? |
|---|---|---|
| `skillink_campus_structure.sql` | Schema only — no rows | **Yes** (safe, it is the design) |
| `skillink_campus_data_<date>.sql` | Schema **and** all rows | **No** — git-ignored, contains real accounts and BCrypt hashes. Submit it, do not publish it. |

### 3.2 The raw commands

From the project root in Git Bash:

```bash
export PATH="/c/xampp/mysql/bin:$PATH"

# Schema only (what goes in the repository)
mysqldump -u root --no-data --routines --triggers skillink_campus \
  > database/exports/skillink_campus_structure.sql

# Schema + data (the submission copy; replace the date)
mysqldump -u root --single-transaction --quick --routines --triggers skillink_campus \
  > database/exports/skillink_campus_data_$(date +%Y%m%d).sql

# One table on its own, e.g. for an appendix
mysqldump -u root --no-data skillink_campus sessions > database/exports/sessions.sql
```

If your MySQL root user has a password, add `-p` (it will prompt):

```bash
mysqldump -u root -p --no-data skillink_campus > structure.sql
```

**Flag notes**

- `--no-data` — structure only, no `INSERT` statements.
- `--single-transaction` — consistent snapshot of InnoDB tables without locking the app out.
- `--quick` — streams rows instead of buffering them, so a big export cannot exhaust memory.
- `--routines --triggers` — include stored procedures/functions/triggers (none today, but harmless and future-proof).
- **No `--databases`.** The dump then contains no `CREATE DATABASE` / `USE`, so importing it can never
  drop or overwrite a different schema. You choose the target database at import time.

### 3.3 What the file should contain

```
-- MariaDB dump 10.19  Distrib 10.4.25-MariaDB, for Win64 (AMD64)
CREATE TABLE `availability_slots` ( ... ) ENGINE=InnoDB ...
CREATE TABLE `booking_requests` ( ... ) ENGINE=InnoDB ...
... 11 CREATE TABLE statements in total ...
-- Dump completed on ...
```

`grep -c 'CREATE TABLE' database/exports/skillink_campus_structure.sql` must print **11**.

---

## 4. Export from phpMyAdmin

If the panel is required to show the GUI route:

1. Start **XAMPP Control Panel** → Start **Apache** and **MySQL**.
2. Open <http://localhost/phpmyadmin>.
3. Click **skillink_campus** in the left sidebar (do not pick a table — pick the database).
4. Open the **Export** tab.
5. **Export method:** `Quick`.
6. **Format:** `SQL`.
7. Under *Format-specific options*:
   - **Output:** `Save output to a file` (this is what produces the `.sql` download).
   - **Dump:** `Structure and data` for the submission copy, `Structure only` for the repository copy.
   - Tick `Add DROP TABLE / VIEW / PROCEDURE / FUNCTION / EVENT / TRIGGER statement`.
   - Tick `Disable foreign key checks` (avoids FK ordering errors on import).
8. Click **Go** and save the file as `skillink_campus_data_YYYYMMDD.sql`.

Take a screenshot of this screen for the appendix (`db-export-phpmyadmin.png`) — it shows the export
options actually used.

---

## 5. Restore / import the dump

### 5.1 phpMyAdmin

1. Left sidebar → **New** → database name `skillink_campus` → collation `utf8mb4_unicode_ci` → **Create**.
2. Select it → **Import** tab → **Choose File** → pick the `.sql` → **Go**.
3. Expect "Import has been successfully finished, N queries executed."

### 5.2 Command line (what to do on a fresh machine)

```bash
export PATH="/c/xampp/mysql/bin:$PATH"

# 1. create an empty target database
mysql -u root -e "CREATE DATABASE skillink_campus CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;"

# 2. load the dump into it
mysql -u root skillink_campus < database/exports/skillink_campus_data_20261201.sql
```

Because the dump has no `USE` statement, the database named on the command line is the only one that
can be touched.

### 5.3 Or rebuild from migrations instead

For a clean developer setup the dump is not required at all:

```bash
php artisan migrate --seed
```

The dump exists for submission and for restoring the demo state (including the demo sessions and
ratings the report needs).

---

## 6. ERD screenshots — MySQL Workbench

Use this when the report needs a professional-looking EER diagram.

### 6.1 Connect

1. Install **MySQL Workbench 8.x** (Community edition is fine).
2. Open it → on the Home screen click the **`+`** next to *MySQL Connections*.
3. Fill in:
   - **Connection Name:** `SkillLink Campus`
   - **Hostname:** `127.0.0.1`
   - **Port:** `3306`
   - **Username:** `root`
4. Click **Store in Vault…** and enter the password (XAMPP's root password is empty — leave it blank and confirm).
5. Click **Test Connection** → expect *Successfully made the MySQL connection*. Click **OK**.

> If the test fails, MySQL is not running: start it in the XAMPP Control Panel and test again.

### 6.2 Reverse engineer the schema into a diagram

1. Double-click the **SkillLink Campus** connection to open it.
2. Menu **Database → Reverse Engineer…** (`Ctrl+R`).
3. *Stored Connection:* `SkillLink Campus` → **Next**.
4. *Select Schemas:* tick **`skillink_campus`** → **Next**.
5. *Select Objects to Reverse Engineer:* leave **Tables** (and Views) ticked, untick routines → **Next**.
6. **Execute** → **Next** → **Finish**. Workbench builds `skillink_campus` EER diagram and shows it.
7. The diagram usually opens small and overlapping: menu **Database → Arrange → Autolayout** (or the
   *Autolayout* toolbar button) to spread the tables out.
8. Zoom with the magnifier at the bottom-left until all 7 tables and their relationship lines are readable.
9. **File → Export → Export as PNG…** → save as `docs/erd/skilllink-erd.png`
   (Workbench exports the whole diagram, which is sharper than a screen grab and shows nothing of your desktop).
   For a PDF appendix use **File → Export → Export as PDF…**.

### 6.3 If "Reverse Engineer" is greyed out

That means no database connection is open. Close the Home tab and open the connection first (step 6.2.1).

---

## 7. ERD screenshots — phpMyAdmin Designer

Fastest route, no extra software.

1. <http://localhost/phpmyadmin> → select **skillink_campus** in the left sidebar.
2. Open the **Designer** tab (top menu, next to *Structure* / *SQL* / *Search*).
3. The canvas shows every table; the lines between them are the 15 foreign keys.
4. Drag the tables so the arrows are readable. Roughly:
   - `users` top-left, `subjects` top-right
   - `tutor_subjects` between them
   - `availability_slots` under `users`
   - `booking_requests` centre, `sessions` right of it, `ratings` bottom-right
5. Use the **zoom** control at the bottom of the canvas, and **Toggle scratchboard** to hide the
   explanatory panel before capturing.
6. Capture with **Win + Shift + S** (Snipping Tool rectangle) and save as
   `docs/erd/skilllink-erd-phpmyadmin.png`.
7. Click **Save** if you want phpMyAdmin to remember the layout (this needs the optional `pmadb` storage
   configured; if the button does nothing, the layout is simply not persisted — harmless).

> The Designer draws a relationship line only where a real foreign key exists. If a line is missing, the
> constraint is missing — check with the query in section 9.

---

## 8. ERD screenshot checklist

Submit/keep these files (create `docs/erd/` first):

| File | What must be visible |
|---|---|
| `docs/erd/skilllink-erd.png` | All 7 application tables, crow's-foot relationship lines, table names and key columns readable |
| `docs/erd/skilllink-erd-phpmyadmin.png` | Same diagram from phpMyAdmin Designer (proves the live DB matches) |
| `docs/erd/db-tables.png` | phpMyAdmin left sidebar expanded, showing `skillink_campus` with its 11 tables |
| `docs/erd/db-export-phpmyadmin.png` | The Export tab with *Save output to a file* and *Structure and data* selected |

Before capturing, confirm:

- [ ] All 7 application tables are on the canvas (`users`, `subjects`, `tutor_subjects`, `availability_slots`, `booking_requests`, `sessions`, `ratings`).
- [ ] `booking_requests → sessions` and `sessions → ratings` are visible — they are the heart of the design.
- [ ] `availability_slots` shows its unique `(tutor_id, starts_at)` key (double booking protection).
- [ ] `ratings` shows the unique `session_id` (one rating per session).
- [ ] Nothing personal is on screen (no browser tabs, no `.env`, no password prompt in the capture).
- [ ] The image is legible at 100% zoom in the report — if not, export as PNG from Workbench instead of snipping.

---

## 9. Verifying an export

After importing into a scratch database, these queries should return the same numbers as the source.
They are also a good live check before the defense.

```sql
-- 1. table count: 11 (7 application + 4 framework)
SELECT COUNT(*) AS tables_total
FROM information_schema.tables
WHERE table_schema = 'skillink_campus';

-- 2. every table is InnoDB / utf8mb4
SELECT table_name, engine, table_collation
FROM information_schema.tables
WHERE table_schema = 'skillink_campus'
ORDER BY table_name;

-- 3. foreign keys: 15 rows, each with its ON DELETE rule
SELECT k.table_name, k.column_name, k.referenced_table_name, k.referenced_column_name, r.delete_rule
FROM information_schema.key_column_usage k
JOIN information_schema.referential_constraints r
  ON r.constraint_schema = k.constraint_schema
 AND r.constraint_name  = k.constraint_name
WHERE k.table_schema = 'skillink_campus'
  AND k.referenced_table_name IS NOT NULL
ORDER BY k.table_name, k.column_name;

-- 4. unique business rules: 8 unique keys besides the primary keys
SELECT DISTINCT table_name, index_name
FROM information_schema.statistics
WHERE table_schema = 'skillink_campus' AND non_unique = 0 AND index_name <> 'PRIMARY'
ORDER BY table_name;

-- 5. row counts of the application tables (demo data at the time of writing:
--    users 12, subjects 11, tutor_subjects 14, availability_slots 30,
--    booking_requests 5, sessions 5, ratings 3)
SELECT 'users' AS t, COUNT(*) AS n FROM users
UNION ALL SELECT 'subjects', COUNT(*) FROM subjects
UNION ALL SELECT 'tutor_subjects', COUNT(*) FROM tutor_subjects
UNION ALL SELECT 'availability_slots', COUNT(*) FROM availability_slots
UNION ALL SELECT 'booking_requests', COUNT(*) FROM booking_requests
UNION ALL SELECT 'sessions', COUNT(*) FROM sessions
UNION ALL SELECT 'ratings', COUNT(*) FROM ratings;
```

Run them in phpMyAdmin's **SQL** tab, or:

```bash
mysql -u root skillink_campus -e "SELECT COUNT(*) FROM information_schema.tables WHERE table_schema='skillink_campus';"
```

Expected: **11 tables, 15 foreign keys, 8 unique keys**, all `InnoDB` / `utf8mb4_unicode_ci`.

To prove an export is restorable without touching the real database:

```bash
export PATH="/c/xampp/mysql/bin:$PATH"
mysql -u root -e "CREATE DATABASE skillink_restore_check CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;"
mysql -u root skillink_restore_check < database/exports/skillink_campus_data_20261201.sql
mysql -u root -e "SELECT COUNT(*) FROM information_schema.tables WHERE table_schema='skillink_restore_check';"   # 11
mysql -u root -e "DROP DATABASE skillink_restore_check;"
```

---

## 10. Troubleshooting

| Symptom | Cause | Fix |
|---|---|---|
| `mysqldump: command not found` | MySQL `bin` folder not on `PATH` | `export PATH="/c/xampp/mysql/bin:$PATH"` or use `MYSQL_BIN=/c/xampp/mysql/bin bash scripts/export-database.sh` |
| `Access denied for user 'root'@'localhost'` | Root has a password | Add `-p` and type it, or set `DB_PASSWORD=...` for the script |
| `Unknown database 'skillink_campus'` | DB not created / MySQL stopped | Create it in phpMyAdmin, start MySQL in XAMPP |
| `ERROR 1217: Cannot delete or update a parent row` on import | Dump ordered with FK checks on | Export with *Disable foreign key checks*, or run `SET FOREIGN_KEY_CHECKS=0;` before importing and `=1;` after |
| `Unknown column 'column_statistics'` / `--column-statistics` error | MySQL 8 client against MariaDB 10.4 | Use XAMPP's own `mysqldump` (`/c/xampp/mysql/bin`), not a separately installed MySQL 8 client |
| Export file is huge | `--quick` missing or a table has binary data | Add `--quick --single-transaction`; today the whole dump is well under 1 MB |
| Workbench "Reverse Engineer" greyed out | No connection open | Open the connection first (section 6.1) |
| Designer shows no relationship lines | No foreign keys in the DB (wrong database selected, or imported a schema-only file without constraints) | Check section 9 query 3 returns 15 rows |
| Import fails with `Specified key was too long` | Old MySQL/MariaDB with `utf8mb4` and a non-InnoDB engine | Confirm `innodb_default_row_format=DYNAMIC`; our schema uses InnoDB throughout |

---

## Committing rules for this project

- `database/exports/skillink_campus_structure.sql` — committed, it documents the schema.
- `database/exports/skillink_campus_data_*.sql` — **never committed**: it contains real accounts and
  password hashes. It is listed in `.gitignore`. Submit the file directly, or share it privately with
  the panel.
- `docs/erd/*.png` — committed once captured (they contain no personal data).
