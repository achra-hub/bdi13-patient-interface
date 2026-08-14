# BDI-13 Doctor Dashboard

Doctor interface for the BDI-13 web application. Lives in `doctor/`, alongside the patient interface in `user/`.

**Stack:** PHP 8+, MySQL (PDO), HTML5, CSS3, vanilla JavaScript. No frameworks.

## Structure

```
doctor/
├── config/       Database configuration (PDO factory)
├── includes/     Auth, security (CSRF/XSS), domain helpers
├── components/   Reusable UI components (sidebar, top nav, icons)
├── database/     MySQL schema and demo seed data
├── assets/       CSS and JavaScript
└── dashboard.php Doctor dashboard page
```

## Setup

1. Create the database and load demo data:

   ```bash
   mysql -u root -p < doctor/database/schema.sql
   mysql -u root -p < doctor/database/seed.sql
   ```

2. Create the application DB user (or set `BDI_DB_*` environment variables):

   ```sql
   CREATE USER 'bdi_app'@'localhost' IDENTIFIED BY 'bdi_app_password';
   GRANT ALL PRIVILEGES ON bdi13.* TO 'bdi_app'@'localhost';
   ```

3. Serve the repository root and open the dashboard:

   ```bash
   php -S 127.0.0.1:8080
   # http://127.0.0.1:8080/doctor/dashboard.php
   ```

Demo doctor account: `dr.house` / `doctor123`

## BDI-13 severity thresholds

| Score | Severity            |
|-------|---------------------|
| 0–4   | No Depression       |
| 5–7   | Mild Depression     |
| 8–15  | Moderate Depression |
| 16+   | Severe Depression   |
