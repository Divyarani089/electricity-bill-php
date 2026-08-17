# Smart Electricity Bill Management System

PHP 8 + MySQL 8, drop-in for XAMPP.

## Install

1. Copy the whole `electricity-bill/` folder into `xampp/htdocs/`.
2. Start Apache and MySQL from the XAMPP control panel.
3. Open `http://localhost/phpmyadmin`, then import `database.sql`
   (or run `mysql -u root < database.sql` from the CLI).
4. If your MySQL root has a password, edit `includes/config.php`.
5. Visit `http://localhost/electricity-bill/`.

## Login

- **Admin** — email `admin@bill.local`, password `admin123`
- **User** — register a new account from the sign-in page.

Change the admin password immediately after first login (Profile page).

## Slab rates

- 0–50 units → ₹3.50 / unit
- 51–150 units → ₹4.00 / unit
- 151–250 units → ₹5.20 / unit
- 251+ units → ₹6.50 / unit

## Features

- Registration + login (bcrypt hashes, CSRF tokens, session-based auth)
- Dashboard with Chart.js consumption trend + stat cards
- Bill Calculation form with live slab preview
- Bill History with search/filter (meter, month, year)
- Detailed bill view + printable PDF (browser Save-as-PDF)
- Mock payment page → marks bill Paid
- Upload bill copy (JPG/PNG/PDF, 5 MB max) — stored in `uploads/`
- Profile management + password change
- Reports (bar/line/doughnut Chart.js)
- Admin panel: user roles (promote/revoke/delete), all-bills view

## Folder layout

```
electricity-bill/
├── database.sql
├── index.php
├── login.php  register.php  logout.php
├── dashboard.php  new_bill.php  history.php
├── view_bill.php  bill_pdf.php  delete_bill.php
├── pay.php  upload_copy.php
├── profile.php  reports.php
├── admin/
│   ├── index.php  users.php  bills.php
├── includes/
│   ├── config.php  functions.php  header.php  footer.php
├── assets/css/style.css
└── uploads/
```

## Security notes

- All queries use prepared statements (mysqli).
- All forms include a CSRF token.
- Passwords use `password_hash()` with bcrypt.
- File upload validates extension and size, but is not sandboxed —
  do not expose this to the public internet without hardening.

## Troubleshooting

- **Blank page** → enable `display_errors=On` in `php.ini` and check the Apache error log.
- **DB connection failed** → edit credentials in `includes/config.php`.
- **PDF prints blank** → allow pop-ups on `localhost` in your browser.
