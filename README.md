**Jawad Ul Bahar | Full-Stack AI Developer | Python • React • AI Automation | SQL & MongoDB**

# VaxiCare — Vaccination Management System

[![PHP](https://img.shields.io/badge/PHP-8.2%2B-777BB4?logo=php&logoColor=white)](https://php.net)
[![MySQL](https://img.shields.io/badge/MySQL%20%2F%20MariaDB-10.4%2B-4479A1?logo=mysql&logoColor=white)](https://mysql.com)
[![Bootstrap](https://img.shields.io/badge/Bootstrap-5-7952B3?logo=bootstrap&logoColor=white)](https://getbootstrap.com)

VaxiCare connects **parents, hospitals and administrators** around one job: getting a child vaccinated without guesswork. Parents find hospitals, check **live vaccine stock**, book an appointment that **reserves one dose immediately**, and track it from *Pending → Approved → Completed*. Hospitals manage their vaccine inventory and approve requests; administrators oversee the whole system. A built-in **VaxiCare Assistant** answers availability, hospital, booking and tracking questions from the live database — no external service or paid key required.

![VaxiCare home](docs/screenshots/01-home.png)

🎬 **Demo video (85 seconds, slow feature-by-feature walkthrough of the running app):** [docs/vaxicare-demo.mp4](docs/vaxicare-demo.mp4)

## What it does

### For parents (`website-2/`)
- Create an account and register one or more children (date of birth, gender, blood group, medical notes).
- Search active hospitals by name or area, with real in-stock dose counts per hospital.
- Search vaccines and see exact stock per hospital — out-of-stock vaccines cannot be booked.
- Book an appointment: choosing a hospital lists **only vaccines that hospital has in stock**; confirming atomically reserves one dose (stock decrements in the same transaction, so the last dose can never be double-booked).
- **My Appointments** tracking page with status filters (pending / approved / completed / rejected) and hospital contact details.
- **Vaccination Reports**: completed vaccinations as a searchable permanent record per child.
- Notifications for upcoming appointments, profile management, feedback and contact forms.

### VaxiCare Assistant
A chat widget on every parent page (`website-2/ai-assistant.php`) that answers from the live tables, for example:
- “Is the Polio vaccine available?” → vaccine, hospital, address and doses in stock.
- “Which hospitals are active?” → live hospital list.
- “How do I book an appointment?” → step-by-step guidance with links.
- “What is my appointment status?” → the signed-in parent's own appointments only.
- It refuses medical-advice questions and points parents to their doctor/hospital.

### For hospitals & administrators (`adminpanel/`)
- Dashboard with live counts: registered children, available vaccine types, pending appointments, completed vaccinations, appointments-by-status and lowest-stock warnings.
- Vaccine inventory: add vaccines, view availability, update quantities/status.
- Parent requests: approve, reject or complete appointments (a hospital can only change its own appointments; the administrator sees all).
- Hospital management, child profiles, completed-vaccine reports and parent feedback.

## Screenshots

| Live vaccine search | VaxiCare Assistant |
|---|---|
| ![Vaccine search](docs/screenshots/02-vaccine-search.png) | ![Assistant](docs/screenshots/03-assistant.png) |

| Booking (in-stock vaccines only) | My Appointments tracking |
|---|---|
| ![Booking](docs/screenshots/06-booking.png) | ![Tracking](docs/screenshots/05-my-appointments.png) |

| Vaccination reports | Admin dashboard |
|---|---|
| ![Reports](docs/screenshots/08-reports.png) | ![Admin dashboard](docs/screenshots/10-admin-dashboard.png) |

More: [parent login](docs/screenshots/04-parent-login.png) · [booking confirmed](docs/screenshots/07-booking-confirmed.png) · [parent profile](docs/screenshots/09-profile.png) · [parent requests](docs/screenshots/11-parent-requests.png)

## How to run

### Option A — Windows + XAMPP (double-click)

1. Install **XAMPP 8.2** (PHP 8.2 + MariaDB) from <https://www.apachefriends.org> — default folder `C:\xampp`. Nothing else is needed; there are no Composer/npm dependencies.
2. Download or clone this repository anywhere (it does **not** need to be inside `htdocs`):
   ```bat
   git clone https://github.com/Jawad-Ul-Bahar/Vaccination-Management-System.git
   cd Vaccination-Management-System
   ```
3. Double-click **`run.bat`**. It starts MySQL if needed, creates the `vaccination_system` database with demo data on first run (existing data is kept on later runs), opens <http://localhost:8080/website-2/> and serves the app. Keep the window open while using it; press `Ctrl+C` to stop.
4. Log in with a demo account below.

### Option B — Manual (any OS)

Prerequisites: **PHP 8.2+** with the `mysqli` extension and **MySQL 8 / MariaDB 10.4+**.

```bash
git clone https://github.com/Jawad-Ul-Bahar/Vaccination-Management-System.git
cd Vaccination-Management-System

# 1. Start MySQL, then create the database + demo data:
php setup.php
#    (equivalent: mysql -u root -p < vaccination_system.sql)

# 2. Serve the project:
php -S localhost:8080 -t .
```

Then open:

- Parent website: <http://localhost:8080/website-2/>
- Hospital / Admin panel: <http://localhost:8080/adminpanel/login.php>

### Configuration

Defaults match XAMPP (`localhost`, user `root`, empty password, database `vaccination_system`). Override with environment variables when needed — no code edits:

```bash
DB_HOST=127.0.0.1 DB_PORT=3306 DB_USER=root DB_PASS=your-password DB_NAME=vaccination_system php -S localhost:8080 -t .
```

`php setup.php --reset` drops and recreates the demo database (use it to restore fresh demo data; it deletes current data).

### Demo accounts

All demo data is fictional. Every account uses the password **`Demo1234!`** (stored only as a bcrypt hash):

| Role | Email | Where |
|---|---|---|
| Parent | `parent@demo.local` | `/website-2/login.php` |
| Hospital | `hospital@demo.local` | `/adminpanel/login.php` |
| Administrator | `admin@demo.local` | `/adminpanel/login.php` |

The seed includes 4 hospitals, 10 vaccines (including out-of-stock examples), registered children, and completed/approved/pending appointments dated relative to import day, so tracking and reports work immediately.

### Troubleshooting

- **“could not connect to its database”** — MySQL is not running. Start it in the XAMPP Control Panel, then reload (or re-run `run.bat`).
- **Port 8080 busy** — stop the other server, or serve on another port: `php -S localhost:8090 -t .` and open that port instead.
- **Want the original demo state back** — run `php setup.php --reset`.

## Tech stack

- **Backend:** PHP 8.2+ (procedural, `mysqli` prepared statements), session-based role access (parent / hospital / admin)
- **Database:** MySQL / MariaDB — 10 tables with foreign keys (`parents`, `children`, `hospitals`, `vaccines`, `appointments`, `vaccination_records`, `hospital_vaccines`, `users`, `feedback`, `contact`)
- **Frontend:** Bootstrap 5 parent website, Bootstrap 4 admin panel, vanilla JavaScript (assistant widget, live homepage search)
- **Assistant:** database-grounded answer engine in PHP — live stock, hospital and appointment lookups, no external API

## Project structure

```
Vaccination-Management-System/
├── run.bat                  # Windows/XAMPP one-click launcher
├── setup.php                # CLI database setup (--reset for fresh demo data)
├── vaccination_system.sql   # Schema + fictional demo seed
├── index.php                # Redirects to the parent website
├── website-2/               # Parent website
│   ├── index.php            # Home + live stats + live search
│   ├── search-hospital.php  # Hospital search with stock counts
│   ├── search-vaccines.php  # Vaccine search with live stock
│   ├── appointment.php      # Booking (atomic dose reservation)
│   ├── appointments.php     # My Appointments status tracking
│   ├── vaccine_report.php   # Completed vaccination reports
│   ├── add_child.php        # Child registration
│   ├── ai-assistant.php     # Assistant answer endpoint (JSON)
│   └── assistant-widget.php # Assistant chat widget
├── adminpanel/              # Hospital / administrator panel
└── docs/                    # Screenshots + demo video
```

## Security notes

- Passwords are hashed with `password_hash()`; legacy plain-text values from older databases verify once and are immediately upgraded to a hash on login.
- Booking, authentication, search, profile and status-update flows use prepared statements; appointment status changes are whitelist-validated and hospital-scoped.
- A parent can only book for their own children and only see their own appointments/reports; the assistant's tracking answers are limited to the signed-in parent.
- The shipped seed contains only fictional demo data — replace demo accounts before any real deployment, and serve over HTTPS.

## Author

**Jawad Ul Bahar** — [GitHub](https://github.com/Jawad-Ul-Bahar)
