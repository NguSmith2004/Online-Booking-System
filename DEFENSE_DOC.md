SmithGo Express — Defense Notes (concise)

Architecture

- Frontend: Single-page UI in `index.php` with client-side view routing and `app.js` for UI interactions.
- Backend: PHP endpoints (`register.php`, `login.php`, `book.php`, `submit_review.php`, `logout.php`) using MySQL.
- Database: MySQL schema in `sql/schema.sql` (users, bookings, reviews).

Key flows to demonstrate

- User registration: show `register.php` creating a user and storing a hashed password.
- Login: `login.php` verifies password using `password_verify` and creates server session.
- Booking flow: show that `book.php` rejects unauthenticated requests and persists bookings for authenticated users.
- Review flow: `submit_review.php` requires a session and records reviews tied to a user.

Security and design choices

- Passwords are hashed using `password_hash` (BCRYPT).
- Database operations use prepared statements (mysqli) to mitigate SQL injection.
- Sessions are used to protect write endpoints (booking, reviews).
- Server-side validation is present for required fields; client-side JS enhances UX but cannot bypass server checks.

How to defend (talking points)

- Explain separation of concerns: static UI vs server-side business logic.
- Emphasize user data protection: hashed passwords, session-based authentication, prepared statements.
- Explain the booking lifecycle: client submits booking form → `book.php` validates session and data → booking stored with `pending` status.
- Describe how you would extend the system: add email verification, admin dashboard to confirm bookings, payment gateway integration (MTN/Orange via API), or move to token-based API (JWT) for an SPA.

Demo script for exam

1. Start XAMPP (Apache + MySQL).
2. Import `sql/schema.sql` into phpMyAdmin.
3. Open `http://localhost/smithGo_Express/index.php`.
4. Register a user and show the database record in phpMyAdmin.
5. Log out and log back in to demonstrate authentication.
6. Create a booking and show the `bookings` table updated.
7. Submit a review and show the `reviews` table updated.
