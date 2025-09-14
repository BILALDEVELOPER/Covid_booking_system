
# Online COVID Test & Vaccination Booking System (PHP + MySQL)

A simple, from-scratch (no framework) PHP application that implements the eProject requirements:
- Roles: **Admin**, **Hospital**, **Patient**
- Features:
  - Patient registration & login
  - Hospital registration & login (Admin approval required)
  - Admin: approve hospitals, manage vaccines list, view all patients & appointments, export reports (daily/weekly/monthly)
  - Patient: search hospitals, request COVID **Test** or **Vaccination**, manage appointments, view results and vaccination status
  - Hospital: approve/reject patient requests, update test results & vaccination status
  - CSV export for reports (openable in Excel)
- Basic Bootstrap UI
- Clear comments in code

## Quick Start

1. Create a MySQL database (e.g. `covid_booking_db`).
2. Import `database.sql` into your DB.
3. Copy this folder to your PHP server (XAMPP/WAMP/LAMP). For example to `htdocs/covid_booking_system`.
4. In `config/config.sample.php`, set your DB credentials, then **rename** it to `config.php`.
5. Open in browser: `http://localhost/covid_booking_system/`

> Default Admin login (created by `database.sql`):
> - Email: `admin@covid.local`
> - Password: `admin123`

## Folder Structure

```
covid_booking_system/
  assets/           # CSS/JS/Images
  auth/             # Login/Logout/Register
  admin/            # Admin area
  hospital/         # Hospital area
  patient/          # Patient area
  includes/         # Shared includes (DB, session, header/footer)
  exports/          # CSV exports generated at runtime
  config/           # DB config (copy sample to config.php)
  index.php         # Landing page / role router
  database.sql      # MySQL schema & seed data
  README.md
```

## Notes
- This is a learning/teaching prototype. Please harden security for production:
  - Validate/sanitize all inputs
  - Use prepared statements everywhere (we do, via `mysqli` bind)
  - Add CSRF protection
  - Consider password reset flow & email verification
  - Restrict file permissions and server settings
