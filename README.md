# 🐾 PetPals Community

A full-stack web application serving as a **multi-step onboarding wizard** for a pet lovers community group.

---

## Tech Stack

| Layer | Technology |
|---|---|
| Backend | PHP (no framework) |
| Frontend | HTML5, CSS3, Bootstrap 5, vanilla JavaScript |
| Database | CSV flat-file (`data/users.csv`, `data/pets.csv`) |
| File Uploads | PHP `move_uploaded_file()` stored in `uploads/` |
| Sessions | PHP native sessions |

---

## Features

- **Multi-step onboarding wizard** (5 steps): account creation, personal info, profile photo, pet info, confirmation
- **Login / Logout** with session management
- **Community dashboard** — card grid showing all members and their pets
- **Edit profile** — update personal info, password, photos, and pet info
- **Delete account** — removes all data and uploaded files
- **CSV flat-file storage** — no database required
- **File uploads** — profile and pet photos stored in `uploads/`
- **Security** — hashed passwords, MIME type validation, output escaping, session guards, `.htaccess` protection
- **Responsive design** — Bootstrap 5, mobile-friendly
- **JavaScript enhancements** — live image preview, password strength meter, confirm-password validation, auto-dismiss alerts

---

## Setup Instructions

### Requirements
- PHP 8.0 or higher (with `fileinfo` extension for MIME type checking)
- A web server (Apache/Nginx) **or** PHP's built-in development server

### Quick Start with PHP Built-in Server

```bash
# Clone / download the project
cd pet-lovers-community

# Ensure data and uploads directories are writable
chmod 775 data/ uploads/profiles/ uploads/pets/

# Start the built-in PHP server
php -S localhost:8080

# Open in your browser
open http://localhost:8080
```

### Apache/Nginx
Point your document root at the project root. Make sure `data/`, `uploads/profiles/`, and `uploads/pets/` are writable by the web server user.

---

## File Structure

```
/
├── index.php                  # Landing page – login or start onboarding
├── logout.php                 # Destroys session, redirects to index
├── dashboard.php              # Post-login: view all community member profiles
├── edit_profile.php           # Edit own profile (all fields except username)
├── delete_profile.php         # Delete own account and all associated data
│
├── onboarding/
│   ├── step1.php              # Step 1 – Username & Password
│   ├── step2.php              # Step 2 – Personal Info
│   ├── step3.php              # Step 3 – Profile Photo upload
│   ├── step4.php              # Step 4 – Pet Info (name, breed, age, photo)
│   └── step5.php              # Step 5 – Confirmation & Save
│
├── includes/
│   ├── db.php                 # CSV read/write helper functions
│   ├── auth.php               # Session helpers (require_login, etc.)
│   ├── header.php             # Shared HTML head + Bootstrap navbar partial
│   └── footer.php             # Shared closing tags partial
│
├── data/
│   ├── users.csv              # Flat-file user database
│   ├── pets.csv               # Flat-file pet database
│   └── .htaccess              # Deny direct HTTP access
│
├── uploads/
│   ├── .gitignore
│   ├── profiles/              # Profile photos
│   │   ├── .htaccess          # Disable PHP execution
│   │   └── .gitkeep
│   └── pets/                  # Pet photos
│       ├── .htaccess          # Disable PHP execution
│       └── .gitkeep
│
└── assets/
    ├── css/
    │   └── style.css          # Custom styles on top of Bootstrap
    └── js/
        └── wizard.js          # Client-side wizard UX enhancements
```

---

## Security Notes

- Passwords are **never stored in plain text** — `password_hash()` / `password_verify()` are used
- All output is sanitized with `htmlspecialchars()`
- File uploads are validated by both **extension** and **MIME type**
- All post-login pages are guarded by `require_login()`
- `data/` directory is protected with `.htaccess` denying direct access
- `uploads/profiles/` and `uploads/pets/` have `.htaccess` disabling PHP execution
- CSV files use `flock()` to prevent race conditions