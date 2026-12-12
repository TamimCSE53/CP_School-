# CP School — Competitive Programming Learning Hub

**CP School** is a responsive competitive programming learning platform covering **C**, **C++ & STL**, **Number Theory**, **Graph Theory**, **Trees & Range Queries**, and **Dynamic Programming**, paired with a PHP + MySQL authentication system and a static-ready frontend.

---

## Project Structure

```text
CP_School-/
├── index.html                      # Static landing page (Vercel / Netlify / GitHub Pages ready)
├── home.php                        # Authenticated landing page (PHP + MySQL mode)
├── pages/
│   ├── c.html                      # Track 01: C Language
│   ├── cpp.html                    # Track 02: C++ & STL
│   ├── number-theory.html          # Track 03: Number Theory
│   ├── graph.html                  # Track 04: Graph Theory
│   ├── tree.html                   # Track 05: Trees, Segment Trees, Fenwick & Tries
│   ├── dp.html                     # Track 06: Dynamic Programming
│   ├── login.html                  # Static login page
│   └── signup.html                 # Static sign-up page
├── auth/
│   ├── controller.php              # Prepared-statement auth, OTP & password reset controller
│   ├── login.php                   # PHP login page
│   ├── signup.php                  # PHP registration with email OTP
│   ├── forgot-password.php         # Password reset request
│   ├── user-otp.php                # Email verification OTP page
│   ├── reset-code.php              # Reset OTP verification
│   ├── new-password.php            # New password form
│   ├── password-changed.php        # Password updated confirmation
│   └── logout.php                  # Session cleanup & logout
├── config/
│   └── database.php                # MySQL connection (env vars + XAMPP defaults)
├── database/
│   └── userform.sql                # MySQL schema for `usertable`
├── assets/
│   ├── css/
│   │   ├── main.css                # Design tokens, responsive navbar & footer
│   │   ├── home.css                # Hero carousel, search results & curriculum grid
│   │   ├── topic.css               # Topic pages & lesson filter layout
│   │   └── auth.css                # Glassmorphic auth card layout
│   ├── js/
│   │   └── main.js                 # Global topic/algorithm search, lesson filter & form validation
│   └── images/
│       ├── auth/                   # Auth background
│       ├── hero/                   # Hero carousel slides
│       └── topics/                 # Topic banners & thumbnails
├── docs/
│   └── xampp-mail-setup.txt        # Local XAMPP SMTP configuration notes
├── Dockerfile                      # PHP 8.2 + Apache + mysqli container for cloud PHP hosting
├── .editorconfig
├── .gitignore
└── README.md
```

---

## Running Locally

### Option 1: Static Frontend Preview (No Database Needed)
```bash
python3 -m http.server 3000
```
Open `http://localhost:3000` in your browser.

### Option 2: Full PHP + MySQL via XAMPP
1. Copy the project folder into `C:\xampp\htdocs\CP_School-` (Windows) or `/opt/lampp/htdocs/CP_School-` (Linux).
2. Start **Apache** and **MySQL** in XAMPP.
3. Open `http://localhost/phpmyadmin`, create a database named `userform`, and import `database/userform.sql`.
4. (Optional) Configure SMTP in `php.ini` / `sendmail.ini` using `docs/xampp-mail-setup.txt` for email OTP delivery.
5. Open `http://localhost/CP_School-/auth/login.php`.

---

## Deployment

### A. Static Curriculum Deployment (Best for Resume Showcase — Vercel / GitHub Pages / Netlify)
- **Vercel:** Import the GitHub repository, set **Framework Preset** to `Other`, leave Build Command and Output Directory empty, and click **Deploy**. (`index.html` at root is served automatically.)
- **GitHub Pages:** Repo **Settings → Pages → Deploy from a branch → `main` → `/ (root)`**.

### B. Full-Stack PHP + MySQL Deployment (Railway / Render / InfinityFree)
- **Render / Railway:** Uses the included `Dockerfile` (`php:8.2-apache` + `mysqli`). Provision a MySQL database (e.g. Railway MySQL / Aiven / FreeSQLDatabase), import `database/userform.sql`, and set environment variables:
  - `DB_HOST`, `DB_USER`, `DB_PASS`, `DB_NAME`, `DB_PORT`, `MAIL_FROM`
- **InfinityFree / Shared cPanel Hosting:** Upload all project files to `htdocs/`, import `database/userform.sql` in phpMyAdmin, and update `config/database.php` (or set env vars).
