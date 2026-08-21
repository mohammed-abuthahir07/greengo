# GreenLoop — PHP / MySQL MVC

Smart waste pickup + recycling wallet platform (Phase 1), built as a classic **MVC** app for XAMPP.

## Stack

- PHP 8 (XAMPP)
- MySQL / MariaDB
- Vanilla CSS + JS (Western pine / copper / denim theme, scroll reveal, count-up, confetti, live ₹ calculator)

## Setup (XAMPP)

1. Start **Apache** and **MySQL** in XAMPP.
2. Import schema + seed:

```bash
C:\xampp\mysql\bin\mysql.exe -u root < C:\xampp\htdocs\greengo\database\schema.sql
C:\xampp\mysql\bin\mysql.exe -u root < C:\xampp\htdocs\greengo\database\seed.sql
```

3. Open: [http://localhost/greengo/public/](http://localhost/greengo/public/)

`app.url` is `auto` and detects the folder path (e.g. `/greengo/public`).

## Deploy on Hostinger (`zayithtech.com/demo/greengo`)

1. Upload the **whole** project into `public_html/demo/greengo` (`app`, `config`, `public`, `database`, `.htaccess`).
2. hPanel → **Databases** → create MySQL database + user. Copy the exact name/user/password (host is usually `localhost`).
3. phpMyAdmin → **click your database name on the left** → Import:
   - `database/schema.sql`
   - then `database/seed.sql`  
   (Do not import into a random DB; Hostinger blocks `CREATE DATABASE` in SQL.)
4. File Manager → inside `demo/greengo/config/`:
   - copy `config.local.php.example` → `config.local.php`
   - edit `config.local.php` and replace name/user/pass with your real Hostinger values
5. PHP version **8.0+** (hPanel → PHP Configuration).
6. Open [https://zayithtech.com/demo/greengo/public/](https://zayithtech.com/demo/greengo/public/)

If the error page still appears, it now shows the real MySQL error plus which host/db/user were used.

## Demo logins

| Role | Phone | Password |
|------|-------|----------|
| Super Admin | 9000000001 | password123 |
| Customer | 9000000002 | password123 |
| Collector | 9000000004 | password123 |
| Fleet Admin | 9000000006 | password123 |

## MVC layout

```
app/
  Controllers/   Home, Auth, Customer, Collector, Admin
  Models/        Users, pickups, wallet ledger, billing, rates…
  Views/         Marketing + portals
  Core/          App, Router, Auth, Database, View
  Helpers/       helpers
config/          config.php, routes.php
database/        schema.sql, seed.sql
public/          front controller + assets
```

## Expandable schema

Designed to grow without constant rewrites:

- `meta_json` / `preferences_json` / `documents_json` on core entities
- `settings` + `feature_flags` tables
- `custom_field_definitions` for future modules
- Versioned `rate_cards` (never overwrite history)
- Immutable `wallet_transactions` ledger

## Core business rules implemented

- Recyclables → instant wallet credit on collector confirm
- Non-recyclables → accrual only; monthly billing job in Admin
- Optional wallet offset when customer opts in
- Zone-aware current rate lookup at collection time

## Architecture

```mermaid
flowchart LR
  Browser --> PublicIndex[public/index.php]
  PublicIndex --> Router
  Router --> Controllers
  Controllers --> Models
  Models --> MySQL[(greenloop DB)]
  Controllers --> Views
```
