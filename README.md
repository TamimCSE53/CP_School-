# CP School — Competitive Programming Learning Hub

**CP School** is a modular, responsive PHP + MySQL competitive programming learning platform covering **C**, **C++ & STL**, **Number Theory**, **Graph Theory**, **Trees & Range Queries**, and **Dynamic Programming**, protected by session-based authentication.

---

## Architecture & Project Structure

```text
CP_School-/
├── index.php                       # Entry point (redirects to auth/login.php or home.php)
├── home.php                        # Authenticated dashboard with live curriculum search
├── .htaccess                       # Sets index.php as default index & disables directory listing
├── data/
│   └── topics.php                  # Single source of truth for all 6 tracks & 139 lectures
├── includes/
│   ├── helpers.php                 # Escaping (e), path (asset_url), and OTP helpers
│   ├── auth-guard.php              # Session + MySQL verification guard for protected pages
│   ├── head.php                    # Shared <head> with cache-busted CSS/JS assets
│   ├── header.php                  # Shared responsive navbar (user badge & Log Out)
│   ├── footer.php                  # Shared footer
│   ├── topic-page.php              # Shared template rendering any track from data/topics.php
│   └── auth-alerts.php             # Shared error/status/OTP alert renderer
├── pages/
│   ├── c.php                       # Track 01: C Language
│   ├── cpp.php                     # Track 02: C++ & STL
│   ├── number-theory.php           # Track 03: Number Theory
│   ├── graph.php                   # Track 04: Graph Theory
│   ├── tree.php                    # Track 05: Trees, Segment Trees, Fenwick & Tries
│   └── dp.php                      # Track 06: Dynamic Programming
├── auth/
│   ├── controller.php              # Prepared-statement auth, OTP & password reset controller
│   ├── login.php                   # Login form
│   ├── signup.php                  # Registration form
│   ├── forgot-password.php         # Password reset request
│   ├── user-otp.php                # Verification OTP page
│   ├── reset-code.php              # Reset OTP verification
│   ├── new-password.php            # New password form
│   ├── password-changed.php        # Password updated confirmation
│   └── logout.php                  # Session cleanup & logout
├── config/
│   └── database.php                # MySQL connection (env vars + local defaults)
├── database/
│   └── userform.sql                # MySQL schema for `usertable`
├── assets/
│   ├── css/                        # main.css, home.css, topic.css, auth.css
│   ├── js/main.js                  # Global search, lesson filter & responsive navbar toggle
│   └── images/                     # Organized hero, auth & topic images
├── docs/
│   └── xampp-mail-setup.txt        # Local XAMPP SMTP configuration notes
├── .editorconfig
├── .gitignore
└── README.md
```

---

## Running Locally (XAMPP)
1. Copy `CP_School-` into `C:\xampp\htdocs\CP_School-` (Windows) or `/opt/lampp/htdocs/CP_School-` (Linux).
2. Start **Apache** and **MySQL** in XAMPP.
3. Open `http://localhost/phpmyadmin`, create database `userform`, and import `database/userform.sql`.
4. Open `http://localhost/CP_School-/`.

---

## Deployment (InfinityFree / Shared PHP Hosting)
1. Create a MySQL database and import `database/userform.sql` via phpMyAdmin.
2. Upload all project files into `htdocs/` (excluding `.git/`).
3. Update `htdocs/config/database.php` with your host, username, password, and database name.
4. Visit your domain — unauthenticated visitors are prompted to log in or sign up first, and logged-in users see their name and **Log Out** button across every page. *(When `MAIL_ENABLED` is not `'true'`, verification codes are displayed directly on the OTP page so signup and password reset work without SMTP.)*
