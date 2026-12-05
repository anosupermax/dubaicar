# Dubai Car Clinic Ltd — Management Portal

Premium automotive dealership + workshop + financing platform for **Dubai Car Clinic Ltd, Abuja, Nigeria**.
Laravel 12 · PHP 8.2+ · MySQL/SQLite · Blade + Tailwind · Alpine.js

## Quick start (local, SQLite)

```bash
cd dubaicar
composer install
cp .env.example .env
php artisan key:generate
php artisan migrate --seed
php artisan serve
```

Open `http://127.0.0.1:8000`. Staff login: `/login`.

### Seeded staff logins (password for all: `password123`)

| Email | Role |
|---|---|
| owner@dubaicarclinic.ng | Owner / Super Admin |
| accountant@dubaicarclinic.ng | Accountant |
| workshop@dubaicarclinic.ng | Workshop Manager |
| adviser@dubaicarclinic.ng | Service Adviser |
| tech1@dubaicarclinic.ng | Technician |
| tech2@dubaicarclinic.ng | Technician |
| inventory@dubaicarclinic.ng | Inventory Officer |
| sales@dubaicarclinic.ng | Sales Officer |

Seeded records are marked `[SEEDED DEMO RECORD]`.

## Switch to MySQL (production)

```bash
# .env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=dubaicar
DB_USERNAME=root
DB_PASSWORD=secret
php artisan migrate --seed
```

For production, prefer MySQL and keep its credentials in the server's `.env`.
If deploying with SQLite instead, set `DB_CONNECTION=sqlite` and point
`DB_DATABASE` to a writable absolute path. Composer creates the default
`database/database.sqlite` file when missing; after deployment, initialize its
schema with:

```bash
php artisan migrate --force
```

Migrations create an empty database; restore a backup first if production data
already exists elsewhere.

## Key features

- **Workshop**: vehicle intake with photo checklist, auto-numbered job cards
  (`DCC-JC-YYYY-000001`), technician assignment, payment gate before work starts,
  QC with AC before/after temps, delivery checklist, cars-in-workshop board.
- **60/40 Service Now, Pay Later**: server-enforced eligibility (Mercedes-Benz &
  Toyota, 2014–2026), integer-kobo 60/40 split, auto 12-month schedule, unique
  payment references, receipts (`DCC-RCT-…`), outstanding/overdue tracking.
- **Warranty**: 1-year AC warranty activates only after verified 60% + completed
  repair; printable card + public verification page `/warranty/verify/{number}`.
- **Return jobs**: 7-day general / 1-year AC windows (server-checked), new return
  card linked to untouched original, cause classification (Workshop / Customer /
  New / Parts fault) with who-pays, owner resolution.
- **Disputes**: evidence attachments, owner decisions, full audit trail.
- **Inventory**: parts with reorder levels, movement ledger (stock never edited
  directly), daily report (Opening+Bought−Used=Closing), Saturday physical
  counts with accountant/owner verification, high-risk flagging, tool register
  with daily checks, suppliers + categories.
- **Sales**: listings, sell flow, buy offers, swap valuations.
- **KYC**: owner-only BVN and NIN checks through LumiID, including loading
  identifiers from a loan application for review; identifiers and complete
  provider responses (including returned biometric images) are encrypted at
  rest and pruned after the configured retention period. The loan-linked
  preliminary affordability score is advisory only and never approves or
  declines an application.
- **Reports**: daily financial, financial (CSV export), workshop, workshop-daily,
  inventory (CSV), sales — with Today/Yesterday/Week/Month/Last-month presets.
- **Cross-cutting**: 7 roles + gates, global search, notification center
  (queued mail+DB, WhatsApp/SMS provider-ready interfaces), audit logs on all
  sensitive actions, private-disk document storage with auth-gated downloads,
  mobile-first responsive UI, daily `dcc:payment-reminders` schedule.

## LumiID KYC configuration

Set `LUMIID_APP_ID` and `LUMIID_SECRET_KEY` in the server environment before
running KYC checks. `LUMIID_BASE_URL` defaults to LumiID's production API, and
`LUMIID_KYC_RETENTION_DAYS` defaults to 365 days. Never commit provider
credentials. Run the normal database migrations when deploying, and keep
Laravel's scheduler running every minute so expired KYC records are pruned.

## Useful commands

```bash
php artisan test                    # 27 tests, in-memory SQLite
php artisan dcc:payment-reminders   # 3-day / due-today / overdue reminders
php artisan schedule:run
```

## Money handling

All money is stored as **integer kobo** (`*_kobo` columns). No float math.
`App\Services\Money` formats; `FinancingService::split()` distributes remainders
across the earliest installments so totals always reconcile.
