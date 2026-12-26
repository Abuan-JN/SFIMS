<div align="center">
  <img src="assets/img/readme-banner.png" alt="Pamantasan ng Lungsod ng Muntinlupa" width="360">
  <h1>SFIMS</h1>
  <p>Supply and Facilities Inventory Management System<br>
     Pamantasan ng Lungsod ng Muntinlupa &middot; Supply and Property Management Office</p>
  <p>
    <img src="https://img.shields.io/badge/version-2.5-2d6a4f" alt="Version 2.5">
    <img src="https://img.shields.io/badge/PHP-7.4%2B%20%7C%208.x-777bb4" alt="PHP 7.4+ / 8.x">
    <img src="https://img.shields.io/badge/license-GPL--3.0--or--Apache--2.0-2d6a4f" alt="License: GPL-3.0 or Apache-2.0">
  </p>
</div>

---

Web-based inventory system for Pamantasan ng Lungsod ng Muntinlupa (PLMun), used by the
Supply and Property Management Office (SPMO) to track consumable supplies and
non-expendable fixed assets from receiving through disposal.

## Features

- **Item catalog** — consumables tracked by quantity; fixed assets tracked as individual
  instances with serial numbers and barcodes.
- **Stock movements** — receiving, disbursement, room/department reassignment, and
  condemnation (repair/disposal) with a full transaction ledger.
- **Barcodes** — automatic barcode assignment per fixed-asset instance, TEC-IT rendering,
  bulk label printing, and a scanner-friendly lookup page.
- **CSV import** — master data (buildings, rooms, departments, sub-categories), item
  catalog, and initial stock intake with downloadable templates.
- **Reports** — filterable inventory, received/issued stock, and fixed-asset register
  with CSV and PDF (jsPDF) export.
- **Access control** — role-based (Admin / Staff), admin-approved registration, CSRF
  protection, login throttling, 30-minute idle session timeout, and audit logging.

## Stack

| Layer      | Technology                                  |
|------------|---------------------------------------------|
| Backend    | PHP 7.4+ (8.x recommended), PDO/MySQL       |
| Frontend   | Bootstrap 5.3, Bootstrap Icons, Select2     |
| Client JS  | Vanilla ES6, jQuery (Select2), jsPDF        |
| Database   | MySQL 8.0+ / MariaDB 10.4+ (InnoDB, utf8mb4) |
| Typography | Inter, self-hosted design tokens in `assets/css/style.css` |

## Project Structure

```text
SFIMS/
├── index.php              # Entry point: routes to dashboard or login
├── dashboard.php          # Role-aware summary statistics
├── credits.php            # About / team page
├── LICENSE                # GNU General Public License v3.0
├── LICENSE.APACHE         # Apache License 2.0
│
├── config/                # app.php (helpers, session, CSRF), database.php (PDO singleton)
├── partials/              # Shared header (shell, sidebar, topbar) and footer
├── auth/                  # login, register, profile, logout
├── admin/                 # Users, buildings/rooms, departments, categories, CSV import, audit logs
├── staff/                 # Receive, disburse, move, condemn, asset views, imports, print forms
├── inventory/             # Item catalog, item details, transactions, barcode tools
├── reports/               # Report builder with CSV/PDF export
├── ajax/                  # JSON endpoints (notification marking)
├── assets/                # css/ (design system), img/ (brand assets)
├── uploads/               # User-uploaded attachments (write permission required)
├── core/                  # test_db.php — development connectivity self-check
├── scripts/               # CLI utilities: stress-data seeding, image optimization
└── docs/                  # database.sql, setup guide, user manual
```

## Installation (XAMPP)

1. Copy the project into your web root, e.g. `C:\xampp\htdocs\sfims`.
2. Start Apache and MySQL, open phpMyAdmin, create a database named `sfims`, and import
   `docs/database.sql`.
3. Set your credentials in `config/database.php` (XAMPP default: `root` with empty password).
4. Set `BASE_URL` in `config/app.php` to your local path, e.g. `http://localhost/sfims/`.
5. Ensure `uploads/` is writable by the web server.
6. Open `http://localhost/sfims/` and sign in with the seeded account:

   | Username | Password   |
   |----------|------------|
   | admin    | password   |

   Change this password immediately via Account Settings.

## Security Notes

- All POST endpoints require CSRF tokens (`csrf_field()` / `verify_csrf_token()`).
- Queries use prepared statements with parameter binding.
- Failed logins are throttled per session (5 attempts, then a 5-minute lockout).
- `uploads/.htaccess` disables script execution in the upload directory.
- Sessions use HttpOnly cookies and expire after 30 minutes of inactivity.

## Documentation

- `docs/setup_guide.md` — XAMPP setup walkthrough
- `docs/user_manual.md` — day-to-day operating guide

## License

Copyright (C) 2025–2026 Pamantasan ng Lungsod ng Muntinlupa — Supply and Property Management Office.

This project is dual-licensed; you may use, modify, and redistribute it under the terms of
either license, at your option:

- **GNU General Public License v3.0** — see [`LICENSE`](LICENSE). Copyleft: derivative works
  must remain free software under the same license.
- **Apache License 2.0** — see [`LICENSE.APACHE`](LICENSE.APACHE). Permissive: permits
  inclusion in proprietary works, with an explicit patent grant and notice requirements.

Unless required by applicable law or agreed to in writing, the software is distributed on an
"AS IS" BASIS, WITHOUT WARRANTIES OR CONDITIONS OF ANY KIND. See the chosen license file for
the specific language governing permissions and limitations.
