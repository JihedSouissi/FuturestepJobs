# Switching from XAMPP / MySQL to PostgreSQL (developer guide)

This project ships with MySQL defaults (historically used with XAMPP). Below are steps to run and use PostgreSQL locally, enable the PHP driver, migrate your Laravel config, and move data from MySQL to PostgreSQL.

---

## 1) Why switch

- PostgreSQL is a powerful, standards-compliant relational DB with strong support for advanced data types and concurrency.

---

## 2) Quick config changes (already applied)

- `config/database.php` default connection set to `pgsql`.
- `.env.example` updated with PostgreSQL defaults (DB_PORT 5432, DB_USERNAME postgres).

If you already have a `.env` in your project, update its values accordingly:

DB_CONNECTION=pgsql
DB_HOST=127.0.0.1
DB_PORT=5432
DB_DATABASE=your_db_name
DB_USERNAME=your_db_user
DB_PASSWORD=your_db_password

---

## 3) Installing PostgreSQL on Windows

Option A — PostgreSQL Installer:
- Download installer from https://www.postgresql.org/download/windows/ and run the installer.
- Note or set the `postgres` user password during install.

Option B — Chocolatey (if installed):

```powershell
choco install postgresql
# After install you might need to restart shell
```

Option C — Docker (recommended for easier dev parity):

```powershell
# run a Postgres container
docker run --name fs-postgres -e POSTGRES_PASSWORD=secret -e POSTGRES_USER=postgres -e POSTGRES_DB=laravel -p 5432:5432 -d postgres:15
```

---

## 4) Enable PHP pgsql extensions (XAMPP)

- Open the `php.ini` used by your PHP installation (for XAMPP it's usually `C:\xampp\php\php.ini`).
- Uncomment/ensure the following lines are present (remove `;`):

```
extension=pgsql
extension=pdo_pgsql
```

- Restart Apache from XAMPP Control Panel.
- Verify with `php -m` or `php -i` that `pgsql` and `pdo_pgsql` are available.

If you're using the PHP built into Docker or a different PHP installation, ensure the corresponding `pdo_pgsql` extension/module is enabled.

---

## 5) Create database & user

Using `psql` (CLI) or PgAdmin:

```sql
-- login as postgres
CREATE USER laravel_user WITH PASSWORD 'secret';
CREATE DATABASE laravel_db OWNER laravel_user;
GRANT ALL PRIVILEGES ON DATABASE laravel_db TO laravel_user;
```

---

## 6) Laravel side: Composer, DBAL and migrations

- If you will change column types or alter existing migration columns after data exists, install Doctrine DBAL for schema alterations:

```bash
composer require doctrine/dbal
```

- Update `.env` to the new Postgres connection values.
- Run migrations (fresh DB):

```bash
php artisan migrate
```

- If you already have data to move from MySQL → Postgres, read below.

---

## 7) Migrating data (MySQL → PostgreSQL)

Recommended: use `pgloader` or Dockerized `pgloader` — it handles type conversions, encodings and indexes.

Example (Dockerized):

```bash
# Replace credentials accordingly
docker run --rm --name pgloader dimitri/pgloader:latest pgloader \
    mysql://root@host:3306/my_source_db \
    postgresql://postgres:secret@host:5432/target_db
```

If you prefer SQL export + manual conversion:
- Use `mysqldump` to get data only (or dumps to CSV). 
- Convert SQL dialects (string escaping, backticks, auto_increment → serial) or import CSV using Postgres `COPY`.

If you only care about schema and will re-create data:
- Create a new Postgres DB and run `php artisan migrate --force`.
- Re-seed your data (`php artisan db:seed`) or re-run import scripts.

---

## 8) Notes & gotchas

- `ENUM` columns: Postgres supports enum types. Laravel migrations using `$table->enum` should work with Postgres, but altering enum values later may require raw SQL or DBAL helper.
- Index lengths: MySQL has length restrictions for `utf8mb4` with older versions. In Postgres you don't have the same restriction — but verify indexed string lengths.
- JSON columns: Postgres `jsonb` is recommended (Laravel `json` maps to `json`/`jsonb`).

---

## 9) Testing & verification

- With `.env` using Postgres values, run:

```bash
php artisan migrate:status
php artisan migrate
php artisan db:seed
# or run unit/feature tests
vendor/bin/phpunit
```

---

If you'd like I can:
- Add a Docker Compose file to run Postgres and PHP together for local development
- Provide a `pgloader` example command tailored to your local XAMPP MySQL instance and this project's DB schema
- Update any migrations that you prefer to make safer for cross-DB compatibility (for example, convert `enum` → `string` + validations)

Tell me which option you prefer and I'll implement it next.
