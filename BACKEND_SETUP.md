Backend setup and deployment notes for SmithGo Express

1. Create the database

- Open phpMyAdmin (usually http://localhost/phpmyadmin) and run the SQL in `sql/schema.sql` or import that file.

2. Configure database connection

- Edit `db.php` if your MySQL root password is set. The defaults are:
  - host: localhost
  - user: root
  - password: (empty)
  - database: smithgo_express

3. Start XAMPP

- Start Apache and MySQL services.
- Place the project in `C:\xampp\htdocs\smithGo_Express` (already present).

4. Access the app

- Visit: http://localhost/smithGo_Express/index.php

5. Notes

- The important backend endpoints are:
  - `register.php` — create account (stores hashed password and starts session)
  - `login.php` — authenticate (uses `password_verify` and starts session)
  - `book.php` — create a booking (requires authenticated session)
  - `submit_review.php` — submit reviews (requires authenticated session)
  - `logout.php` — destroy session

- Default database schema is in `sql/schema.sql`.
