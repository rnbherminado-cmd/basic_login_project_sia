# Student Login System - Project Structure

## Directory Layout

```
sia#1/
├── index.php              # Main login page (HTML form, loads external CSS/JS)
├── db.sql                 # Database schema - import this first
│
├── css/
│   └── style.css          # Styling for login page
│
├── html/                  # Reserved for future HTML pages
│
├── js/
│   └── login.js           # Login/register form handling (client-side)
│
└── php/
    ├── admin/             # Admin pages (future)
    ├── auth/              # Authentication handlers
    │   ├── login.php      # Login handler - validates credentials
    │   ├── register.php   # Registration handler - creates new user
    │   └── logout.php     # Logout handler - destroys session
    ├── config/
    │   └── db.php         # Database connection helper
    ├── dashboard.php      # Student home page (protected by session)
    ├── inventory/         # Inventory pages (future)
    ├── locations/         # Locations pages (future)
    ├── products/          # Products pages (future)
    ├── reports/           # Reports pages (future)
    ├── sales/             # Sales pages (future)
    └── users/             # User management pages (future)
```

## Setup Instructions

### 1. Create Database

Open phpMyAdmin or MySQL CLI and run:

```sql
mysql -u root -p < db.sql
```

Or import `db.sql` via phpMyAdmin.

### 2. Verify Database Connection

Check that `php/config/db.php` has the correct credentials:

- Host: `127.0.0.1`
- Database: `sia_db`
- User: `root`
- Password: (empty for XAMPP default)

### 3. Access the Application

Visit: `http://localhost/sia/sia%231/index.php`

(The `%23` is URL-encoded `#` since folder names have `#` in them)

## File Flow

1. **index.php** - Entry point, loads login/register forms
2. **js/login.js** - Handles form submission via AJAX
3. **php/auth/login.php** or **php/auth/register.php** - Process credentials
4. **php/config/db.php** - Connect to database
5. **php/dashboard.php** - Protected student homepage (redirects to login if not authenticated)

## Features

✅ User registration with password hashing  
✅ Login with session management  
✅ Protected dashboard (requires login)  
✅ Logout with session cleanup  
✅ Clean separation of concerns (HTML/CSS/JS/PHP)
