# Student Registration System (PHP + MySQL)

**Name:** Emmanuel Ekoro Enang

**Matric Number:** 23/CSC/097

**Course Code:** CSC 282  

**Assignment Title:** Student Registration System

---

## Overview
A minimal CRUD web application built with PHP (PDO) and MySQL to register, view, update, and delete student records.

## Repository Naming
Per instructions, name your repo:
```
github.com/username/csc-regno-assignment-repo
```
Replace `username` with your GitHub handle and `csc-regno` with your registration number.

## Quick Start

1. **Create database and table**
   - Create a database (e.g., `csc_assignment`).
   - Import `database.sql` into your MySQL server.

2. **Configure database connection**
   - Open `config.php` and set your DB credentials.

3. **Run locally**
   - Copy this folder into your PHP server root (e.g., `htdocs` for XAMPP or `www` for WAMP).
   - Visit: `http://localhost/Enang_registration-system/`

4. **Screenshots**
   - After running the app, take interface screenshots and place them in the `screenshots/` folder (already included).

## File Structure
```
.
├── README.md
├── config.php
├── index.php              # List & search students
├── create.php             # Add a student
├── store.php              # Handle create
├── edit.php               # Edit form
├── update.php             # Handle update
├── delete.php             # Handle delete
├── database.sql           # Schema & sample data
├── assets/
│   └── styles.css         # Basic styling
└── screenshots/
    └── .keep              # Put UI snapshots here
```

## Security Notes
- Uses PDO with prepared statements to prevent SQL injection.
- Basic server-side validation is included.
- For production, add CSRF tokens, authentication, and stricter validation.

## License
MIT (or your preferred license).
